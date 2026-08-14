<?php

namespace App\DTOs;

readonly class SendNotificationDTO
{
    public function __construct(
        public int $notificationId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            notificationId: $data['notification_id'],
        );
    }
}
