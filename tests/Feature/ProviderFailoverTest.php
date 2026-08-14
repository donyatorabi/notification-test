<?php

namespace Tests\Feature;

use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Exceptions\ProviderSendFailedException;
use App\Models\Channel;
use App\Models\Notification;
use App\Models\Provider;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\ProcessPreparedNotification;
use App\Services\Providers\ProviderRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakeProviderRegistry;
use Tests\TestCase;

class ProviderFailoverTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_uses_the_assigned_provider_when_it_succeeds(): void
    {
        [$userNotification, $primary, $fallback] = $this->makeUserNotificationWithProviders();
        $providers = $this->fakeProviders();

        app(ProcessPreparedNotification::class)->handle($userNotification);

        $this->assertSame([$primary->id], $providers->attempts);
        $this->assertSame($primary->id, $userNotification->fresh()->provider_id);
        $this->assertSame(UserNotificationStatusEnum::SENT, $userNotification->fresh()->status);
        $this->assertNotSame($fallback->id, $userNotification->fresh()->provider_id);
    }

    public function test_it_switches_to_the_next_provider_when_the_first_fails(): void
    {
        [$userNotification, $primary, $fallback] = $this->makeUserNotificationWithProviders();
        $providers = $this->fakeProviders([$primary->id]);

        app(ProcessPreparedNotification::class)->handle($userNotification);

        $this->assertSame([$primary->id, $fallback->id], $providers->attempts);
        $this->assertSame($fallback->id, $userNotification->fresh()->provider_id);
        $this->assertSame(UserNotificationStatusEnum::SENT, $userNotification->fresh()->status);
    }

    public function test_it_does_not_send_again_after_a_successful_send(): void
    {
        [$userNotification, $primary] = $this->makeUserNotificationWithProviders();
        $providers = $this->fakeProviders();
        $processor = app(ProcessPreparedNotification::class);

        $processor->handle($userNotification);
        $processor->handle($userNotification);

        $this->assertSame([$primary->id], $providers->attempts);
        $this->assertNotNull($userNotification->fresh()->sent_at);
    }

    public function test_it_does_not_use_providers_from_another_channel(): void
    {
        [$userNotification, $primary, $fallback] = $this->makeUserNotificationWithProviders();
        $otherChannel = Channel::factory()->email()->create();
        $otherChannelProvider = Provider::factory()->create(['channel_id' => $otherChannel->id]);
        $providers = $this->fakeProviders([$primary->id]);

        app(ProcessPreparedNotification::class)->handle($userNotification);

        $this->assertSame([$primary->id, $fallback->id], $providers->attempts);
        $this->assertNotContains($otherChannelProvider->id, $providers->attempts);
        $this->assertSame($fallback->id, $userNotification->fresh()->provider_id);
    }

    public function test_it_fails_when_every_provider_on_the_preferred_channel_fails(): void
    {
        [$userNotification, $primary, $fallback] = $this->makeUserNotificationWithProviders();
        $this->fakeProviders([$primary->id, $fallback->id]);

        $this->expectException(ProviderSendFailedException::class);
        $this->expectExceptionMessage('All providers failed to send the notification.');

        app(ProcessPreparedNotification::class)->handle($userNotification);
    }

    /**
     * @param  array<int, int>  $failingProviderIds
     */
    private function fakeProviders(array $failingProviderIds = []): FakeProviderRegistry
    {
        $registry = new FakeProviderRegistry($failingProviderIds);

        $this->app->instance(ProviderRegistry::class, $registry);

        return $registry;
    }

    /**
     * @return array{0: UserNotification, 1: Provider, 2: Provider}
     */
    private function makeUserNotificationWithProviders(): array
    {
        $channel = Channel::factory()->sms()->create();
        $primary = Provider::factory()->twilio()->create(['channel_id' => $channel->id]);
        $fallback = Provider::factory()->plivo()->create(['channel_id' => $channel->id]);
        $user = User::factory()->create(['preferred_channel_id' => $channel->id]);

        $notification = Notification::query()->create([
            'content' => 'Hello world',
            'status' => NotificationStatusEnum::DRAFT,
        ]);

        $userNotification = UserNotification::query()->create([
            'notification_id' => $notification->id,
            'user_id' => $user->id,
            'provider_id' => $primary->id,
            'status' => UserNotificationStatusEnum::DRAFT,
        ]);

        return [$userNotification, $primary, $fallback];
    }
}
