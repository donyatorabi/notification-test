<?php

namespace App\Listeners;

use App\Events\PushNotificationPrepared;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPushNotification implements ShouldBeUnique, ShouldQueue
{
    public int $uniqueFor = 120;

    public function __construct(private readonly ProcessPreparedNotification $processor) {}

    public function uniqueId(PushNotificationPrepared $event): string
    {
        return $event->userNotification->id;
    }

    public function viaQueue(PushNotificationPrepared $event): string
    {
        return $event->userNotification->notification?->queue()
            ?? config('notification.queues.default');
    }

    public function handle(PushNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification);
    }
}
