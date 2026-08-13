<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $channels = Channel::pluck('id');

        User::factory()
            ->count(100)
            ->create([
                'preferred_channel_id' => fn () => $channels->random(),
            ]);
    }
}
