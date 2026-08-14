<?php

namespace App\Repositories;

use App\Models\UserNotification;

interface UserNotificationRepositoryInterface
{
    public function create(array $data): UserNotification;

    public function update(array $data, array $criteria): int;
}
