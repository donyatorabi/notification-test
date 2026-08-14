<?php

namespace App\Repositories;

use App\Models\Provider;
use Illuminate\Support\Collection;

class ProviderRepository implements ProviderRepositoryInterface
{
    public function findFirstByChannelId(int $channelId): ?Provider
    {
        return Provider::query()
            ->where('channel_id', $channelId)
            ->orderBy('id')
            ->first();
    }

    public function findByChannelId(int $channelId): Collection
    {
        return Provider::query()
            ->where('channel_id', $channelId)
            ->orderBy('id')
            ->get();
    }
}
