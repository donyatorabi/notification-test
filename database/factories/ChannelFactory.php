<?php

namespace Database\Factories;

use App\Enums\ChannelTypeEnum;
use App\Models\Channel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Channel>
 */
class ChannelFactory extends Factory
{
    protected $model = Channel::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(ChannelTypeEnum::values()),
        ];
    }

    public function sms(): static
    {
        return $this->state(['name' => ChannelTypeEnum::SMS->value]);
    }

    public function email(): static
    {
        return $this->state(['name' => ChannelTypeEnum::EMAIL->value]);
    }

    public function push(): static
    {
        return $this->state(['name' => ChannelTypeEnum::PUSH->value]);
    }
}
