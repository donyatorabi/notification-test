<?php

namespace App\Services;

use App\DTOs\CreateNotificationDTO;
use App\DTOs\SendNotificationDTO;
use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Models\Notification;
use App\Repositories\NotificationRepositoryInterface;
use App\Repositories\ProviderRepositoryInterface;
use App\Repositories\UserNotificationRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notificationRepository,
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
        private readonly ProviderRepositoryInterface $providerRepository,
        private readonly ChannelNotificationDispatcher $channelNotificationDispatcher,
    ) {}

    public function createNotification(CreateNotificationDTO $data)
    {
        return DB::transaction(function () use ($data) {
            $notification = $this->notificationRepository->create([
                'content' => $data->content,
                'status' => NotificationStatusEnum::DRAFT,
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

            $this->userNotificationRepository->update([
                'status' => UserNotificationStatusEnum::DISPATCHED,
            ], [
                'notification_id' => $notification->id,
                'status' => UserNotificationStatusEnum::DRAFT,
            ]);

            return $notification->fresh(['userNotifications.provider.channel']);
        });

        foreach ($notification->userNotifications as $userNotification) {
            $this->channelNotificationDispatcher->dispatch($userNotification);
        }

        return $notification;
    }
}
