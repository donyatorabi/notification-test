<?php

namespace Tests\Feature;

use App\Enums\NotificationStatusEnum;
use App\Enums\UserNotificationStatusEnum;
use App\Events\EmailNotificationPrepared;
use App\Events\PushNotificationPrepared;
use App\Events\SmsNotificationPrepared;
use App\Jobs\ProcessUserNotificationChunk;
use App\Jobs\SendNotificationJob;
use App\Listeners\SendEmailNotification;
use App\Listeners\SendPushNotification;
use App\Listeners\SendSmsNotification;
use App\Models\Channel;
use App\Models\Notification;
use App\Models\Provider;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SendNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_dispatches_a_queued_send_job(): void
    {
        Bus::fake([
            SendNotificationJob::class,
            ProcessUserNotificationChunk::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->sms()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Bus::assertDispatched(SendNotificationJob::class, function (SendNotificationJob $job) use ($notification) {
            return $job->notificationId === $notification->id
                && $job->queue === config('notification.queues.default');
        });
    }

    public function test_otp_send_job_goes_on_the_otp_queue(): void
    {
        Bus::fake([
            SendNotificationJob::class,
            ProcessUserNotificationChunk::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->sms()->create(), [
            'priority' => 'otp',
        ]);

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Bus::assertDispatched(SendNotificationJob::class, function (SendNotificationJob $job) {
            return $job->queue === config('notification.queues.otp');
        });
    }

    public function test_otp_chunk_jobs_stay_on_the_otp_queue(): void
    {
        Bus::fake([ProcessUserNotificationChunk::class]);

        $notification = $this->storeNotification(Channel::factory()->sms()->create(), [
            'priority' => 'otp',
        ]);

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Bus::assertDispatched(ProcessUserNotificationChunk::class, function (ProcessUserNotificationChunk $job) {
            return $job->queue === config('notification.queues.otp');
        });
    }

    public function test_otp_sms_listener_is_queued_on_otp(): void
    {
        Queue::fake();

        $notification = $this->storeNotification(Channel::factory()->sms()->create(), [
            'priority' => 'otp',
        ]);

        $userNotification = UserNotification::query()
            ->where('notification_id', $notification->id)
            ->with(['notification', 'provider.channel'])
            ->firstOrFail();

        SmsNotificationPrepared::dispatch($userNotification);

        Queue::assertPushedOn(config('notification.queues.otp'), CallQueuedListener::class, function (CallQueuedListener $job) {
            return $job->class === SendSmsNotification::class;
        });
    }

    public function test_send_job_queues_user_notifications_in_chunks(): void
    {
        Bus::fake([ProcessUserNotificationChunk::class]);
        config(['notification.send_chunk_size' => 2]);

        $channel = Channel::factory()->sms()->create();
        $provider = Provider::factory()->create(['channel_id' => $channel->id]);
        $notification = $this->storeNotification($channel);

        foreach (User::factory()->count(3)->create() as $user) {
            UserNotification::query()->create([
                'notification_id' => $notification->id,
                'user_id' => $user->id,
                'provider_id' => $provider->id,
                'status' => UserNotificationStatusEnum::DRAFT,
            ]);
        }

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Bus::assertDispatched(ProcessUserNotificationChunk::class, 2);
    }

    public function test_sms_notification_dispatches_sms_event(): void
    {
        Event::fake([
            SmsNotificationPrepared::class,
            EmailNotificationPrepared::class,
            PushNotificationPrepared::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->sms()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")
            ->assertOk()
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
            'status' => UserNotificationStatusEnum::DISPATCHED->value,
        ]);

        Event::assertDispatched(SmsNotificationPrepared::class, function (SmsNotificationPrepared $event) use ($notification) {
            return $event->userNotification->notification_id === $notification->id;
        });
        Event::assertNotDispatched(EmailNotificationPrepared::class);
        Event::assertNotDispatched(PushNotificationPrepared::class);
    }

    public function test_email_notification_dispatches_email_event(): void
    {
        Event::fake([
            SmsNotificationPrepared::class,
            EmailNotificationPrepared::class,
            PushNotificationPrepared::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->email()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Event::assertDispatched(EmailNotificationPrepared::class);
        Event::assertNotDispatched(SmsNotificationPrepared::class);
        Event::assertNotDispatched(PushNotificationPrepared::class);
    }

    public function test_push_notification_dispatches_push_event(): void
    {
        Event::fake([
            SmsNotificationPrepared::class,
            EmailNotificationPrepared::class,
            PushNotificationPrepared::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->push()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        Event::assertDispatched(PushNotificationPrepared::class);
        Event::assertNotDispatched(SmsNotificationPrepared::class);
        Event::assertNotDispatched(EmailNotificationPrepared::class);
    }

    public function test_sms_listener_sends_through_sms_channel(): void
    {
        $channel = Channel::factory()->sms()->create();
        $provider = Provider::factory()->create(['channel_id' => $channel->id]);
        $notification = $this->storeNotification($channel);

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        $userNotification = UserNotification::query()->firstOrFail();

        $this->assertSame(UserNotificationStatusEnum::SENT, $userNotification->status);
        $this->assertSame($provider->id, $userNotification->provider_id);
    }

    public function test_email_listener_sends_through_email_channel(): void
    {
        $notification = $this->storeNotification(Channel::factory()->email()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        $this->assertDatabaseHas('user_notifications', [
            'notification_id' => $notification->id,
            'status' => UserNotificationStatusEnum::SENT->value,
        ]);
    }

    public function test_push_listener_sends_through_push_channel(): void
    {
        $notification = $this->storeNotification(Channel::factory()->push()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        $this->assertDatabaseHas('user_notifications', [
            'notification_id' => $notification->id,
            'status' => UserNotificationStatusEnum::SENT->value,
        ]);
    }

    public function test_listeners_are_registered_for_channel_events(): void
    {
        Event::fake();

        Event::assertListening(SmsNotificationPrepared::class, SendSmsNotification::class);
        Event::assertListening(EmailNotificationPrepared::class, SendEmailNotification::class);
        Event::assertListening(PushNotificationPrepared::class, SendPushNotification::class);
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
        Event::fake([
            SmsNotificationPrepared::class,
            EmailNotificationPrepared::class,
            PushNotificationPrepared::class,
        ]);

        $notification = $this->storeNotification(Channel::factory()->sms()->create());

        $this->postJson("/api/notifications/{$notification->id}/send")->assertOk();

        $response = $this->postJson("/api/notifications/{$notification->id}/send");

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['notification_id']);

        Event::assertDispatchedTimes(SmsNotificationPrepared::class, 1);
    }

    private function storeNotification(Channel $channel, array $extra = []): Notification
    {
        if (! Provider::query()->where('channel_id', $channel->id)->exists()) {
            Provider::factory()->create(['channel_id' => $channel->id]);
        }

        $user = User::factory()->create();

        $this->postJson('/api/notifications', array_merge([
            'user_id' => $user->id,
            'preferred_type' => $channel->id,
            'content' => 'Hello world',
        ], $extra))->assertCreated();

        return Notification::query()->latest('id')->firstOrFail();
    }
}
