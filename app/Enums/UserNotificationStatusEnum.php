<?php

namespace App\Enums;

enum UserNotificationStatusEnum: string
{
    use BaseEnumTrait;

    case DRAFT = 'draft';
    case DISPATCHED = 'dispatched';
    case IN_QUEUE = 'in_queue';
    case PREPARED_FOR_SENT = 'prepared_for_sent';
    case DELIVERED = 'delivered';
    case SENT = 'sent';
}
