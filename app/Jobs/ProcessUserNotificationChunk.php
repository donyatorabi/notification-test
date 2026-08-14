<?php

namespace App\Jobs;

use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\ChannelNotificationDispatcher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUserNotificationChunk implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 300;

    public int $tries = 3;

    public int $uniqueFor = 300;

    /**
     * @param  array<int, string>  $userNotificationIds
     */
    public function __construct(public readonly array $userNotificationIds) {}

    public function uniqueId(): string
    {
        $ids = $this->userNotificationIds;
        sort($ids);

        return implode(',', $ids);
    }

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
