<?php

namespace App\Events;

use App\Models\UserNotification;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PushNotificationPrepared
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly UserNotification $userNotification) {}
}
