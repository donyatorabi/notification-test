<?php

namespace App\Jobs;

use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\ChannelNotificationDispatcher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUserNotificationChunk implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 300;

    public int $tries = 3;

    /**
     * @param  array<int, string>  $userNotificationIds
     */
    public function __construct(public readonly array $userNotificationIds) {}

    public function handle(
        UserNotificationRepositoryInterface $userNotificationRepository,
        ChannelNotificationDispatcher $channelNotificationDispatcher,
    ): void {
        if ($this->userNotificationIds === []) {
            return;
        }

        $userNotifications = $userNotificationRepository->getDraftWithProviderByIds($this->userNotificationIds);

        if ($userNotifications->isEmpty()) {
            return;
        }

        $userNotificationRepository->markDispatchedByIds(
            $userNotifications->pluck('id')->all()
        );

        foreach ($userNotifications as $userNotification) {
            $channelNotificationDispatcher->dispatch($userNotification);
        }
    }
}
