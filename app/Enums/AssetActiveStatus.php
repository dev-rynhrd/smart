<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical activation status values for assets.
 */
enum AssetActiveStatus: string
{
    use HasValues;

    case BELUM_AKTIF = 'belum_aktif';
    case AKTIF = 'aktif';
    case TIDAK_AKTIF = 'tidak_aktif';
}
