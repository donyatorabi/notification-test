<?php

namespace App\Repositories;

use App\Models\Provider;

interface ProviderRepositoryInterface
{
    public function findFirstByChannelId(int $channelId): ?Provider;
}
