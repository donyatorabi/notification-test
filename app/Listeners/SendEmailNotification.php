<?php

namespace App\Listeners;

use App\Events\EmailNotificationPrepared;
use App\Services\ProcessPreparedNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmailNotification implements ShouldBeUnique, ShouldQueue
{
    public int $uniqueFor = 120;

    public function __construct(private readonly ProcessPreparedNotification $processor) {}

    public function uniqueId(EmailNotificationPrepared $event): string
    {
        return $event->userNotification->id;
    }

    public function viaQueue(EmailNotificationPrepared $event): string
    {
        return $event->userNotification->notification?->queue()
            ?? config('notification.queues.default');
    }

    public function handle(EmailNotificationPrepared $event): void
    {
        $this->processor->handle($event->userNotification);
    }
}
