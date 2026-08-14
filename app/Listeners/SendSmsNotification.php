<?php

namespace App\Listeners;

use App\Events\SmsNotificationPrepared;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSmsNotification implements ShouldBeUnique, ShouldQueue
{
    public int $uniqueFor = 120;

    public function __construct(private readonly ProcessPreparedNotification $processor) {}

    public function uniqueId(SmsNotificationPrepared $event): string
    {
        return $event->userNotification->id;
    }

    public function viaQueue(SmsNotificationPrepared $event): string
    {
        return $event->userNotification->notification?->queue()
            ?? config('notification.queues.default');
    }

    public function handle(SmsNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification);
    }
}
