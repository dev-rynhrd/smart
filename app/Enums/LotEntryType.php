<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical entry type values for inventory lots.
 */
enum LotEntryType: string
{
    use HasValues;

    case PROCUREMENT = 'procurement';
    case HIBAH = 'hibah';
}
