<?php

namespace App\Enums;

trait BaseEnumTrait
{
    /**
     * Get all enum cases.
     *
     * @return array<int, static>
     */
    public static function casesArray(): array
    {
        return static::cases();
    }

    /**
     * Get all enum values.
     *
     * @return array<int, string|int>
     */
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }

    /**
     * Get all enum case names.
     *
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_column(static::cases(), 'name');
    }

    /**
     * Get an associative array of name => value.
     *
     * @return array<string, string|int>
     */
    public static function toArray(): array
    {
        return array_combine(
            static::names(),
            static::values()
        );
    }

    /**
     * Check if a value exists in the enum.
     */
    public static function hasValue(string|int $value): bool
    {
        return in_array($value, static::values(), true);
    }

    /**
     * Check if a case name exists.
     */
    public static function hasName(string $name): bool
    {
        return array_key_exists($name, static::toArray());
    }

    /**
     * Get enum case by value.
     */
    public static function fromValue(string|int $value): ?static
    {
        return static::tryFrom($value);
    }
}
