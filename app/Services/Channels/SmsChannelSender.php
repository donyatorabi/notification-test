<?php

namespace App\Services\Channels;

use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;

class SmsChannelSender implements ChannelSenderInterface
{
    public function send(UserNotification $userNotification): void
    {
        $userNotification->loadMissing(['user', 'notification']);

        Log::info('Sending SMS notification', [
            'user_notification_id' => $userNotification->id,
            'phone_number' => $userNotification->user->phone_number,
            'content' => $userNotification->notification->content,
        ]);
    }
}
