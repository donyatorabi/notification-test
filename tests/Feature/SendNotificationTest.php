<?php

namespace Tests\Feature;

use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Events\SmsNotificationPrepared;
use App\Models\Channel;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SendNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_can_be_sent(): void
    {
        Event::fake([SmsNotificationPrepared::class]);

        $user = User::factory()->create();
        $channel = Channel::factory()->create();

        $this->postJson('/api/notifications', [
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ])->assertCreated();

        $notification = Notification::query()->firstOrFail();

        $response = $this->postJson("/api/notifications/{$notification->id}/send");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Notification sent successfully.',
            ]);

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'status' => NotificationStatusEnum::SENT->value,
        ]);

        $this->assertDatabaseHas('user_notifications', [
            'notification_id' => $notification->id,
            'user_id' => $user->id,
            'status' => UserNotificationStatusEnum::DISPATCHED->value,
        ]);

        Event::assertDispatched(SmsNotificationPrepared::class, function (SmsNotificationPrepared $event) use ($notification) {
            return $event->notification->id === $notification->id;
        });
    }

    public function test_notification_must_exist(): void
    {
        $response = $this->postJson('/api/notifications/999999/send');

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['notification_id']);
    }

    public function test_only_draft_notifications_can_be_sent(): void
    {
        Event::fake([SmsNotificationPrepared::class]);

        $user = User::factory()->create();
        $channel = Channel::factory()->create();

        $this->postJson('/api/notifications', [
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ])->assertCreated();

        $notification = Notification::query()->firstOrFail();

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        $response = $this->postJson("/api/notifications/{$notification->id}/send");

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['notification_id']);

        Event::assertDispatchedTimes(SmsNotificationPrepared::class, 1);
    }
}
