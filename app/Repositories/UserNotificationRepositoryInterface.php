<?php

namespace App\Repositories;

use App\Models\UserNotification;

interface UserNotificationRepositoryInterface
{
    public function create(array $data): UserNotification;
}
