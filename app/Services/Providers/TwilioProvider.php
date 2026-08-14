<?php

namespace App\Services\Providers;

use App\Enums\ProviderTypeEnum;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;

class TwilioProvider implements ProviderInterface
{
    public function type(): ProviderTypeEnum
    {
        return ProviderTypeEnum::TWILIO;
    }

    public function send(UserNotification $userNotification): void
    {
        Log::info('Sending SMS via Twilio', [
            'user_notification_id' => $userNotification->id,
            'phone_number' => $userNotification->user->phone_number,
            'content' => $userNotification->notification->content,
        ]);
    }
}
