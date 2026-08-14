<?php

namespace App\Services\Channels;

use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;

class EmailChannelSender implements ChannelSenderInterface
{
    public function send(UserNotification $userNotification): void
    {
        $userNotification->loadMissing(['user', 'notification']);

        Mail::raw($userNotification->notification->content, function ($message) use ($userNotification) {
            $message
                ->to($userNotification->user->email)
                ->subject('Notification');
        });
    }
}
