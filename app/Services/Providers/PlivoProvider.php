<?php

namespace App\Services\Providers;

use App\Enums\ProviderTypeEnum;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;

class PlivoProvider implements ProviderInterface
{
    public function type(): ProviderTypeEnum
    {
        return ProviderTypeEnum::PLIVO;
    }

    public function send(UserNotification $userNotification): void
    {
        Log::info('Sending SMS via Plivo', [
            'user_notification_id' => $userNotification->id,
            'phone_number' => $userNotification->user->phone_number,
            'content' => $userNotification->notification->content,
        ]);
    }
}
