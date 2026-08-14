<?php

namespace App\Jobs;

use App\Repositories\UserNotificationRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 3600;

    public int $tries = 3;

    public function __construct(public readonly int $notificationId) {}

    public function handle(UserNotificationRepositoryInterface $userNotificationRepository): void
    {
        $chunkSize = (int) config('notification.send_chunk_size', 1000);

        $userNotificationRepository->chunkDraftIdsByNotificationId(
            $this->notificationId,
            $chunkSize,
            function (array $ids) {
                ProcessUserNotificationChunk::dispatch($ids);
            },
        );
    }
}
