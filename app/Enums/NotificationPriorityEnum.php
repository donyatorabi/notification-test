<?php

namespace App\Enums;

enum NotificationPriorityEnum: string
{
    use BaseEnumTrait;

    case NORMAL = 'normal';
    case OTP = 'otp';
}
