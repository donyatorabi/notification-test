<?php

namespace Database\Factories;

use App\Enums\ChannelTypeEnum;
use App\Enums\ProviderTypeEnum;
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
        $provider = fake()->randomElement(ProviderTypeEnum::cases());

        return [
            'name' => $provider->value,
            'channel_id' => Channel::factory()->state([
                'name' => $provider->channel()->value,
            ]),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Provider $provider) {
            $channel = $provider->channel_id !== null
                ? Channel::query()->find($provider->channel_id)
                : null;

            if ($channel === null) {
                return;
            }

            $channelType = ChannelTypeEnum::tryFrom($channel->name);
            $matching = $channelType !== null
                ? ProviderTypeEnum::forChannel($channelType)
                : [];

            if ($matching === []) {
                return;
            }

            $current = ProviderTypeEnum::tryFrom($provider->name);

            if ($current !== null && $current->channel() === $channelType) {
                return;
            }

            $provider->name = fake()->randomElement($matching)->value;
        });
    }

    public function twilio(): static
    {
        return $this->forProvider(ProviderTypeEnum::TWILIO);
    }

    public function plivo(): static
    {
        return $this->forProvider(ProviderTypeEnum::PLIVO);
    }

    public function ses(): static
    {
        return $this->forProvider(ProviderTypeEnum::SES);
    }

    public function sendgrid(): static
    {
        return $this->forProvider(ProviderTypeEnum::SENDGRID);
    }

    private function forProvider(ProviderTypeEnum $provider): static
    {
        return $this->state(fn () => [
            'name' => $provider->value,
            'channel_id' => Channel::factory()->state([
                'name' => $provider->channel()->value,
            ]),
        ]);
    }
}
