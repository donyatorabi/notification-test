<?php

namespace App\Enums;

enum NotificationStatusEnum: string
{
    use BaseEnumTrait;

    case DRAFT = 'draft';
    case SENT = 'sent';
}
