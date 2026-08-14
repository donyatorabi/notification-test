<?php

namespace App\Services\Channels;

use App\Models\UserNotification;

interface ChannelSenderInterface
{
    public function send(UserNotification $userNotification): void;
}
