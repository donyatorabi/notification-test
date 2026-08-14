<?php

namespace App\Listeners;

use App\Events\SmsNotificationPrepared;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSmsNotification implements ShouldQueue
{
    public function __construct(private readonly ProcessPreparedNotification $processor) {}

    public function handle(SmsNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification);
    }
}
