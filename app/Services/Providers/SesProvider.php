<?php

namespace App\Services\Providers;

use App\Enums\ProviderTypeEnum;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;

class SesProvider implements ProviderInterface
{
    public function type(): ProviderTypeEnum
    {
        return ProviderTypeEnum::SES;
    }

    public function send(UserNotification $userNotification): void
    {
        Mail::raw($userNotification->notification->content, function ($message) use ($userNotification) {
            $message
                ->to($userNotification->user->email)
                ->subject('Notification');
        });
    }
}
