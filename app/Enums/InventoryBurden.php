<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical cost/burden allocation values for assets and lots.
 */
enum InventoryBurden: string
{
    use HasValues;

    case CORPORATE = 'corporate';
    case PROJECT = 'project';
}
