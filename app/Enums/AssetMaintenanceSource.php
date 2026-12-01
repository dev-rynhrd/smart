<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical maintenance source values.
 */
enum AssetMaintenanceSource: string
{
    use HasValues;

    case SMART = 'smart';
    case TISU = 'tisu';
}
