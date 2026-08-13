<?php

namespace Database\Seeders;

use App\Models\Channel;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    public function run(): void
    {
        Channel::insert([
            ['name' => 'SMS'],
            ['name' => 'Email'],
            ['name' => 'Push'],
        ]);
    }
}
