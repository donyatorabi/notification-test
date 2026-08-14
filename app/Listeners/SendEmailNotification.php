<?php

namespace App\Listeners;

use App\Events\EmailNotificationPrepared;
use App\Services\Channels\EmailChannelSender;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmailNotification implements ShouldQueue
{
    public function __construct(
        private readonly ProcessPreparedNotification $processor,
        private readonly EmailChannelSender $sender,
    ) {}

    public function handle(EmailNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification, $this->sender);
    }
}
