<?php

namespace App\Repositories;

use App\Models\UserNotification;

class UserNotificationRepository implements UserNotificationRepositoryInterface
{
    public function create(array $data): UserNotification
    {
        return UserNotification::create($data);
    }
}
