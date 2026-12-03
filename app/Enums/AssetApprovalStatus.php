<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical pending approval stage values for assets.
 */
enum AssetApprovalStatus: string
{
    use HasValues;

    case PENDING_DM = 'pending_dm';
    case PENDING_BOD_BOC = 'pending_bod_boc';
}
