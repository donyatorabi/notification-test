<?php

namespace App\Repositories;

use App\Models\Provider;

class ProviderRepository implements ProviderRepositoryInterface
{
    public function findFirstByChannelId(int $channelId): ?Provider
    {
        return Provider::query()
            ->where('channel_id', $channelId)
            ->first();
    }
}
