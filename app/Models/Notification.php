<?php

namespace App\Models;

use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Notification extends Model
{
    protected $fillable = [
        'content',
        'status',
        'priority',
        'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'status' => NotificationStatusEnum::class,
            'priority' => NotificationPriorityEnum::class,
        ];
    }

    public function queue(): string
    {
        if ($this->priority === NotificationPriorityEnum::OTP) {
            return (string) config('notification.queues.otp');
        }

        return (string) config('notification.queues.default');
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }
}
