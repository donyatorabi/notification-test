<?php

namespace App\Enums;

enum ProviderTypeEnum: string
{
    use BaseEnumTrait;

    case TWILIO = 'Twilio';
    case PLIVO = 'Plivo';
    case SES = 'SES';
    case SENDGRID = 'SendGrid';

    public function channel(): ChannelTypeEnum
    {
        return match ($this) {
            self::TWILIO, self::PLIVO => ChannelTypeEnum::SMS,
            self::SES, self::SENDGRID => ChannelTypeEnum::EMAIL,
        };
    }

    /**
     * @return array<int, self>
     */
    public static function forChannel(ChannelTypeEnum $channel): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $provider) => $provider->channel() === $channel,
        ));
    }
}
