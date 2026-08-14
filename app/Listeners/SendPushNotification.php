<?php

namespace App\Listeners;

use App\Events\PushNotificationPrepared;
use App\Services\Channels\PushChannelSender;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPushNotification implements ShouldQueue
{
    public function __construct(
        private readonly ProcessPreparedNotification $processor,
        private readonly PushChannelSender $sender,
    ) {}

    public function handle(PushNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification, $this->sender);
    }
}
