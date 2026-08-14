<?php

namespace App\Services\Channels;

use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;

class PushChannelSender implements ChannelSenderInterface
{
    public function send(UserNotification $userNotification): void
    {
        $userNotification->loadMissing(['user', 'notification']);

        Log::info('Sending push notification', [
            'user_notification_id' => $userNotification->id,
            'user_id' => $userNotification->user->id,
            'content' => $userNotification->notification->content,
        ]);
    }
}
