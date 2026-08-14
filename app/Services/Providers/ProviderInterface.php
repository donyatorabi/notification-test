<?php

namespace App\Services\Providers;

use App\Enums\ProviderTypeEnum;
use App\Models\UserNotification;

interface ProviderInterface
{
    public function type(): ProviderTypeEnum;

    public function send(UserNotification $userNotification): void;
}
