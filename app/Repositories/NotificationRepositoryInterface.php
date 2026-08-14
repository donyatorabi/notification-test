<?php

namespace App\Repositories;

use App\Models\Notification;

interface NotificationRepositoryInterface
{
    public function create(array $data): Notification;

    public function findById(int $id): ?Notification;

    public function findByCondition(array $condition): ?Notification;

    public function update(array $data, array $criteria): int;
}
