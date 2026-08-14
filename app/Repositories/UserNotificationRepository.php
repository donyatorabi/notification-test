<?php

namespace App\Repositories;

use App\Enums\UserNotificationStatusEnum;
use App\Models\UserNotification;
use Closure;
use Illuminate\Support\Collection;

class UserNotificationRepository implements UserNotificationRepositoryInterface
{
    public function create(array $data): UserNotification
    {
        return UserNotification::create($data);
    }

    public function update(array $data, array $criteria): int
    {
        return UserNotification::query()->where($criteria)->update($data);
    }

    public function chunkDraftIdsByNotificationId(int $notificationId, int $chunkSize, Closure $callback): void
    {
        UserNotification::query()
            ->where('notification_id', $notificationId)
            ->where('status', UserNotificationStatusEnum::DRAFT)
            ->select('id')
            ->chunkById($chunkSize, function (Collection $chunk) use ($callback) {
                $ids = $chunk->pluck('id')->all();

                if ($ids !== []) {
                    $callback($ids);
                }
            });
    }

    public function getDraftWithProviderByIds(array $ids): Collection
    {
        return UserNotification::query()
            ->whereIn('id', $ids)
            ->where('status', UserNotificationStatusEnum::DRAFT)
            ->with(['user', 'notification', 'provider.channel'])
            ->get();
    }

    public function findWithSendRelations(string $id): UserNotification
    {
        return UserNotification::query()
            ->with(['user', 'notification', 'provider.channel'])
            ->findOrFail($id);
    }

    public function markDispatchedByIds(array $ids): int
    {
        return UserNotification::query()
            ->whereIn('id', $ids)
            ->where('status', UserNotificationStatusEnum::DRAFT)
            ->update(['status' => UserNotificationStatusEnum::DISPATCHED]);
    }

    public function markSent(string $id): bool
    {
        return UserNotification::query()
            ->where('id', $id)
            ->whereNull('sent_at')
            ->update([
                'status' => UserNotificationStatusEnum::SENT,
                'sent_at' => now(),
            ]) > 0;
    }
}
