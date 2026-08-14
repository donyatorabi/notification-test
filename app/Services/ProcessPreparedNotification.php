<?php

namespace App\Services;

use App\Enums\UserNotificationStatusEnum;
use App\Models\UserNotification;
use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\Channels\ChannelSenderInterface;

class ProcessPreparedNotification
{
    public function __construct(
        private readonly UserNotificationRepositoryInterface $userNotificationRepository,
    ) {}

    public function handle(UserNotification $userNotification, ChannelSenderInterface $sender): void
    {
        $this->transition($userNotification, UserNotificationStatusEnum::IN_QUEUE);
        $this->transition($userNotification, UserNotificationStatusEnum::PREPARED_FOR_SENT);

        $sender->send($userNotification);

        $this->transition($userNotification, UserNotificationStatusEnum::SENT);
    }

    private function transition(UserNotification $userNotification, UserNotificationStatusEnum $status): void
    {
        $this->userNotificationRepository->update(
            ['status' => $status],
            ['id' => $userNotification->id],
        );

        $userNotification->status = $status;
    }
}
