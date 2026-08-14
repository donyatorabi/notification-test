<?php

namespace App\Services;

use App\DTOs\CreateNotificationDTO;
use App\Enums\NotificationStatusEnum;
use App\Repositories\NotificationRepositoryInterface;
use App\Repositories\UserNotificationRepositoryInterface;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface     $notificationRepository,
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
    )
    {
    }

    public function createNotification(CreateNotificationDTO $data)
    {
        return DB::transaction(function () use ($data) {
            $notification = $this->notificationRepository->create([
                'content' => $data->content,
                'status'  => NotificationStatusEnum::DRAFT,
            ]);

            $this->userNotificationRepository->create([
                'notification_id' => $notification->id,
                'user_id'         => $data->userId,
                'provider_id'     => null,
                'sent'            => false,
            ]);

            return $notification;
        });
    }
}
