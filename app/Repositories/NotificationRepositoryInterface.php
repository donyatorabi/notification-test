<?php

namespace App\Repositories;

use App\Models\Notification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface
{
    public function create(array $data): Notification;

    public function findById(int $id): ?Notification;

    public function findByCondition(array $condition): ?Notification;

    public function findWithRecipients(int $id): Notification;

    public function paginate(array $filters): LengthAwarePaginator;

    public function update(array $data, array $criteria): int;
}
