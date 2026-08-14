<?php

namespace App\Services;

use App\Enums\ChannelTypeEnum;
use App\Events\EmailNotificationPrepared;
use App\Events\PushNotificationPrepared;
use App\Events\SmsNotificationPrepared;
use App\Models\UserNotification;
use InvalidArgumentException;

class ChannelNotificationDispatcher
{
    public function dispatch(UserNotification $userNotification): void
    {
        $userNotification->loadMissing('provider.channel');

        $channel = $userNotification->provider?->channel;

        if ($channel === null) {
            throw new InvalidArgumentException('User notification is missing a provider channel.');
        }

        $channelType = ChannelTypeEnum::fromName($channel->name);

        match ($channelType) {
            ChannelTypeEnum::SMS => SmsNotificationPrepared::dispatch($userNotification),
            ChannelTypeEnum::EMAIL => EmailNotificationPrepared::dispatch($userNotification),
            ChannelTypeEnum::PUSH => PushNotificationPrepared::dispatch($userNotification),
        };
    }
}
