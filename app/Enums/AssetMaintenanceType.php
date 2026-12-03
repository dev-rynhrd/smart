<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical maintenance type and source values.
 */
enum AssetMaintenanceType: string
{
    use HasValues;

    case PREVENTIVE = 'preventive';
    case CORRECTIVE = 'corrective';
}
