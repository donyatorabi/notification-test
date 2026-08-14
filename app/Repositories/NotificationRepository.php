<?php

namespace App\Repositories;

use App\Models\Notification;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function create(array $data): Notification
    {
        return Notification::create($data);
    }

    public function findById(int $id): ?Notification
    {
        return Notification::query()->find($id);
    }

    public function findByCondition(array $condition): ?Notification
    {
        return Notification::query()->where($condition)->first();
    }

    public function update(array $data, array $criteria): int
    {
        return Notification::query()->where($criteria)->update($data);
    }
}
