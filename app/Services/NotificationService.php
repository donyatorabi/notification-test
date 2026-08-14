<?php

namespace App\Services;

use App\DTOs\CreateNotificationDTO;
use App\DTOs\SendNotificationDTO;
use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Jobs\SendNotificationJob;
use App\Models\Notification;
use App\Repositories\NotificationRepositoryInterface;
use App\Repositories\ProviderRepositoryInterface;
use App\Repositories\UserNotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository,
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
        private readonly ProviderRepositoryInterface $providerRepository,
    ) {}

    public function createNotification(CreateNotificationDTO $data)
    {
        if ($data->idempotencyKey) {
            $existing = $this->notificationRepository->findByCondition([
                'idempotency_key' => $data->idempotencyKey,
            ]);

            if ($existing) {
                return $existing;
            }
        }

        return DB::transaction(function () use ($data) {
            $notification = $this->notificationRepository->create([
                'content' => $data->content,
                'status' => NotificationStatusEnum::DRAFT,
                'priority' => $data->priority,
                'idempotency_key' => $data->idempotencyKey,
            ]);

            $this->userNotificationRepository->create([
                'notification_id' => $notification->id,
                'user_id' => $data->userId,
                'provider_id' => $this->providerRepository->findFirstByChannelId($data->preferredType)?->id,
                'status' => UserNotificationStatusEnum::DRAFT,
            ]);

            return $notification;
        });
    }

    public function listNotifications(array $filters): LengthAwarePaginator
    {
        return $this->notificationRepository->paginate($filters);
    }

    public function getNotification(int $id): Notification
    {
        return $this->notificationRepository->findWithRecipients($id);
    }

    public function sendNotification(SendNotificationDTO $data): Notification
    {
        $notification = DB::transaction(function () use ($data) {
            $notification = $this->notificationRepository->findById($data->notificationId);

            if ($notification === null) {
                throw (new ModelNotFoundException)->setModel(Notification::class, $data->notificationId);
            }

            $this->notificationRepository->update([
                'status' => NotificationStatusEnum::SENT,
            ], ['id' => $notification->id]);

            return $notification->fresh();
        });

        SendNotificationJob::dispatch($notification->id)
            ->onQueue($notification->queue());

        return $notification;
    }
}
