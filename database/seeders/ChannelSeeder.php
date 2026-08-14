<?php

namespace Database\Seeders;

use App\Enums\ChannelTypeEnum;
use App\Models\Channel;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ChannelTypeEnum::cases() as $channel) {
            Channel::query()->firstOrCreate(['name' => $channel->value]);
        }
    }
}
