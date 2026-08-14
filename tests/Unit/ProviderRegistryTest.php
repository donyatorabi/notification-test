<?php

namespace Tests\Unit;

use App\Enums\ProviderTypeEnum;
use App\Exceptions\ProviderSendFailedException;
use App\Models\Provider;
use App\Services\Providers\PlivoProvider;
use App\Services\Providers\ProviderRegistry;
use App\Services\Providers\SendGridProvider;
use App\Services\Providers\SesProvider;
use App\Services\Providers\TwilioProvider;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProviderRegistryTest extends TestCase
{
    #[DataProvider('providers')]
    public function test_it_resolves_a_registered_provider(ProviderTypeEnum $type, string $providerClass): void
    {
        $provider = new Provider(['name' => $type->value]);

        $resolved = app(ProviderRegistry::class)->for($provider);

        $this->assertInstanceOf($providerClass, $resolved);
        $this->assertSame($type, $resolved->type());
    }

    public function test_register_adds_a_provider(): void
    {
        $registry = new ProviderRegistry;
        $registry->register(app(TwilioProvider::class));

        $resolved = $registry->for(new Provider(['name' => ProviderTypeEnum::TWILIO->value]));

        $this->assertInstanceOf(TwilioProvider::class, $resolved);
    }

    public function test_it_rejects_an_unregistered_provider(): void
    {
        $this->expectException(ProviderSendFailedException::class);
        $this->expectExceptionMessage('Unsupported provider [Unknown].');

        app(ProviderRegistry::class)->for(new Provider(['name' => 'Unknown']));
    }

    /**
     * @return array<string, array{0: ProviderTypeEnum, 1: class-string}>
     */
    public static function providers(): array
    {
        return [
            'Twilio' => [ProviderTypeEnum::TWILIO, TwilioProvider::class],
            'Plivo' => [ProviderTypeEnum::PLIVO, PlivoProvider::class],
            'SES' => [ProviderTypeEnum::SES, SesProvider::class],
            'SendGrid' => [ProviderTypeEnum::SENDGRID, SendGridProvider::class],
        ];
    }
}
