<?php

namespace Tests\Feature;

use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Models\Channel;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_can_be_created(): void
    {
        $user = User::factory()->create();
        $channel = Channel::factory()->create();
        $provider = Provider::factory()->create(['channel_id' => $channel->id]);

        $response = $this->postJson('/api/notifications', [
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('notifications', [
            'content' => 'Hello world',
            'status' => NotificationStatusEnum::DRAFT->value,
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $user->id,
            'provider_id' => $provider->id,
            'status' => UserNotificationStatusEnum::DRAFT->value,
        ]);
    }

    public function test_user_id_is_required(): void
    {
        $channel = Channel::factory()->create();
        Provider::factory()->create(['channel_id' => $channel->id]);

        $response = $this->postJson('/api/notifications', [
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['user_id']);
    }

    public function test_user_must_exist(): void
    {
        $channel = Channel::factory()->create();
        Provider::factory()->create(['channel_id' => $channel->id]);

        $response = $this->postJson('/api/notifications', [
            'user_id' => 999999,
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['user_id']);
    }

    public function test_preferred_type_must_be_a_valid_channel(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/notifications', [
            'user_id' => $user->id,
            'preferred_type' => 999999,
            'content' => 'Hello world',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['preferred_type']);
    }

    public function test_content_is_required(): void
    {
        $user = User::factory()->create();
        $channel = Channel::factory()->create();
        Provider::factory()->create(['channel_id' => $channel->id]);

        $response = $this->postJson('/api/notifications', [
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['content']);
    }
}
