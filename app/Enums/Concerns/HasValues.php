<?php

namespace App\Enums\Concerns;

/**
 * Shared helper methods for string-backed enums.
 */
trait HasValues
{
    /**
     * Return all backing values for this enum.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return a Laravel validation `in:` rule string for all enum values.
     */
    public static function inRule(): string
    {
        return 'in:' . implode(',', self::values());
    }
}
