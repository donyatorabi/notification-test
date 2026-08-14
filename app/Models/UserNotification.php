<?php

namespace App\Models;

use App\Enums\UserNotificationStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    use HasUlids;

    protected $fillable = [
        'notification_id',
        'user_id',
        'provider_id',
        'status',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => UserNotificationStatusEnum::class,
            'sent_at' => 'datetime',
        ];
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }
}
