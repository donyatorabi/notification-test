<?php

namespace App\Services\Channels\Handlers;

use App\Models\UserNotification;

interface ProviderHandlerInterface
{
    public function setNext(self $handler): self;

    public function handle(UserNotification $userNotification): bool;
}
