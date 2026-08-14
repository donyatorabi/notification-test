<?php

namespace Database\Seeders;

use App\Enums\ProviderTypeEnum;
use App\Models\Channel;
use App\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ProviderTypeEnum::cases() as $provider) {
            $channel = Channel::query()
                ->where('name', $provider->channel()->value)
                ->firstOrFail();

            Provider::query()->firstOrCreate(
                ['name' => $provider->value],
                ['channel_id' => $channel->id],
            );
        }
    }
}
