<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical physical condition values for assets.
 */
enum AssetCondition: string
{
    use HasValues;

    case BAGUS = 'bagus';
    case RUSAK = 'rusak';
    case DITANDAI_RUSAK_TOTAL = 'ditandai_rusak_total';
    case RUSAK_TOTAL = 'rusak_total';
    case HILANG = 'hilang';

    /**
     * Return the human-readable Indonesian display label for the condition.
     */
    public function label(): string
    {
        return match ($this) {
            self::BAGUS => 'Bagus',
            self::RUSAK => 'Rusak',
            self::DITANDAI_RUSAK_TOTAL => 'Ditandai Rusak Total',
            self::RUSAK_TOTAL => 'Rusak Total',
            self::HILANG => 'Hilang',
        };
    }
}
