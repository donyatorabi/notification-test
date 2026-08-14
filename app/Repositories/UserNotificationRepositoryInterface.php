<?php

namespace App\Repositories;

use App\Models\UserNotification;
use Closure;
use Illuminate\Support\Collection;

interface UserNotificationRepositoryInterface
{
    public function create(array $data): UserNotification;

    public function update(array $data, array $criteria): int;

    public function chunkDraftIdsByNotificationId(int $notificationId, int $chunkSize, Closure $callback): void;

    public function getDraftWithProviderByIds(array $ids): Collection;

    public function findWithSendRelations(string $id): UserNotification;

    public function markDispatchedByIds(array $ids): int;

    public function markSent(string $id): bool;
}
