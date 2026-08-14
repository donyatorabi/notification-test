<?php

namespace Database\Factories;

use App\Models\Channel;
use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    protected $model = Provider::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'channel_id' => Channel::factory(),
        ];
    }
}
