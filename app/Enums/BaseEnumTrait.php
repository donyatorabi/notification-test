<?php

namespace App\Enums;

trait BaseEnumTrait
{
    /**
     * @return array<int, static>
     */
    public static function casesArray(): array
    {
        return static::cases();
    }

    /**
     * @return array<int, string|int>
     */
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }

    /**
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_column(static::cases(), 'name');
    }

    /**
     * @return array<string, string|int>
     */
    public static function toArray(): array
    {
        return array_combine(
            static::names(),
            static::values()
        );
    }

    public static function hasValue(string|int $value): bool
    {
        return in_array($value, static::values(), true);
    }

    public static function hasName(string $name): bool
    {
        return array_key_exists($name, static::toArray());
    }

    public static function fromValue(string|int $value): ?static
    {
        return static::tryFrom($value);
    }
}
