<?php

namespace App\Repositories;

use App\Models\Notification;

interface NotificationRepositoryInterface
{
    public function create(array $data): Notification;
}
