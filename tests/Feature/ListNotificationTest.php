<?php

namespace Tests\Feature;

use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Models\Channel;
use App\Models\Notification;
use App\Models\Provider;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_notifications(): void
    {
        $this->storeNotification('Hello world');
        $this->storeNotification('Second one');

        $response = $this->getJson('/api/notifications');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');
    }

    public function test_it_filters_by_status(): void
    {
        $draft = $this->storeNotification('Draft');
        $this->storeNotification('Already sent');

        Notification::query()->where('id', '!=', $draft->id)->update([
            'status' => NotificationStatusEnum::SENT,
        ]);

        $this->getJson('/api/notifications?status=draft')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $draft->id);
    }

    public function test_it_filters_by_priority(): void
    {
        $this->storeNotification('Normal');
        $otp = $this->storeNotification('Your code is 1234', ['priority' => 'otp']);

        $this->getJson('/api/notifications?priority=otp')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $otp->id);
    }

    public function test_it_filters_by_user_id(): void
    {
        $mine = $this->storeNotification('For me');
        $this->storeNotification('For someone else');

        $userId = UserNotification::query()
            ->where('notification_id', $mine->id)
            ->value('user_id');

        $this->getJson('/api/notifications?user_id='.$userId)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $mine->id);
    }

    public function test_it_filters_by_idempotency_key(): void
    {
        $this->storeNotification('First', ['idempotency_key' => 'otp-1']);
        $match = $this->storeNotification('Second', ['idempotency_key' => 'otp-2']);

        $this->getJson('/api/notifications?idempotency_key=otp-2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $match->id);
    }

    public function test_it_filters_by_created_at_range(): void
    {
        $this->travelTo(now()->subDays(3));
        $this->storeNotification('Old');
        $this->travelBack();

        $recent = $this->storeNotification('Recent');

        $this->getJson('/api/notifications?from='.now()->toDateString())
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $recent->id);
    }

    public function test_it_filters_by_recipient_status(): void
    {
        $draft = $this->storeNotification('Still draft');
        $sent = $this->storeNotification('Recipient sent');

        UserNotification::query()
            ->where('notification_id', $sent->id)
            ->update([
                'status' => UserNotificationStatusEnum::SENT,
                'sent_at' => now(),
            ]);

        $this->getJson('/api/notifications?recipient_status=sent')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $sent->id);

        $this->getJson('/api/notifications?recipient_status=draft')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $draft->id);
    }

    public function test_status_must_be_valid(): void
    {
        $this->getJson('/api/notifications?status=whatever')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_it_shows_a_notification_with_recipients(): void
    {
        $notification = $this->storeNotification('Hello world', ['priority' => 'otp']);
        $recipient = UserNotification::query()
            ->where('notification_id', $notification->id)
            ->firstOrFail();

        $this->getJson("/api/notifications/{$notification->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $notification->id)
            ->assertJsonPath('data.content', 'Hello world')
            ->assertJsonPath('data.priority', 'otp')
            ->assertJsonPath('data.recipients_count', 1)
            ->assertJsonPath('data.recipients.0.id', $recipient->id)
            ->assertJsonPath('data.recipients.0.user_id', $recipient->user_id)
            ->assertJsonPath('data.recipients.0.status', 'draft');
    }

    public function test_show_returns_not_found_when_missing(): void
    {
        $this->getJson('/api/notifications/999999')->assertNotFound();
    }

    private function storeNotification(string $content, array $extra = []): Notification
    {
        $channel = Channel::factory()->create();
        Provider::factory()->create(['channel_id' => $channel->id]);
        $user = User::factory()->create();

        $this->postJson('/api/notifications', array_merge([
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
            'content' => $content,
        ], $extra))->assertCreated();

        return Notification::query()->latest('id')->firstOrFail();
    }
}
