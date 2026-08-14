<?php

namespace App\Repositories;

use App\Models\Provider;
use Illuminate\Support\Collection;

interface ProviderRepositoryInterface
{
    public function findFirstByChannelId(int $channelId): ?Provider;

    /**
     * @return Collection<int, Provider>
     */
    public function findByChannelId(int $channelId): Collection;
}
