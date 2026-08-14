<?php

namespace App\Enums;

use InvalidArgumentException;

enum ChannelTypeEnum: string
{
    use BaseEnumTrait;

    case SMS = 'SMS';
    case EMAIL = 'Email';
    case PUSH = 'Push';

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $case) {
            if (strcasecmp($case->value, $name) === 0) {
                return $case;
            }
        }

        throw new InvalidArgumentException("Unsupported notification channel [{$name}].");
    }
}
