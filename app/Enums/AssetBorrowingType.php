<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical borrowing type values for assets.
 */
enum AssetBorrowingType: string
{
    use HasValues;

    case LT = 'lt';
    case ST = 'st';
}
