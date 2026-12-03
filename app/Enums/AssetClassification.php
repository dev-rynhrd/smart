<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical classification values for assets.
 */
enum AssetClassification: string
{
    use HasValues;

    case ASET = 'aset';
    case INVENTARIS = 'inventaris';
}
