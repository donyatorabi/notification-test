<?php

namespace App\Services\Providers;

use App\Enums\ProviderTypeEnum;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;

class SendGridProvider implements ProviderInterface
{
    public function type(): ProviderTypeEnum
    {
        return ProviderTypeEnum::SENDGRID;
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
