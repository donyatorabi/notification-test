<?php

namespace App\DTOs;

use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;

readonly class CreateNotificationDTO
{
    public function __construct(
        public int $userId,
        public int $preferredType,
        public string $content,
        public NotificationPriorityEnum $priority = NotificationPriorityEnum::NORMAL,
        public ?string $idempotencyKey = null,
        public NotificationStatusEnum $status = NotificationStatusEnum::DRAFT,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            preferredType: $data['preferred_type'],
            content: $data['content'],
            priority: isset($data['priority'])
                ? NotificationPriorityEnum::from($data['priority'])
                : NotificationPriorityEnum::NORMAL,
            idempotencyKey: $data['idempotency_key'] ?? null,
        );
    }
}
