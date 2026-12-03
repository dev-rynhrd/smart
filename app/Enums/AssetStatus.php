<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical operational status values for assets.
 */
enum AssetStatus: string
{
    use HasValues;

    case BELUM_DIVERIFIKASI = 'belum_diverifikasi';
    case VERIFIKASI_DITOLAK = 'verifikasi_ditolak';
    case TERSEDIA = 'tersedia';
    case DI_ASSIGN_LT = 'di_assign_lt';
    case DIPINJAM_ST = 'dipinjam_st';
    case DIPINJAM_SEWA = 'dipinjam_sewa';
    case ASSIGNMENT_TAK_VALID = 'assignment_tak_valid';
    case LISENSI_KEDALUWARSA = 'lisensi_kedaluwarsa';
    case DIHAPUS = 'dihapus';

    /**
     * Return the human-readable Indonesian display label for the asset status.
     */
    public function label(): string
    {
        return match ($this) {
            self::BELUM_DIVERIFIKASI => 'Belum Diverifikasi',
            self::VERIFIKASI_DITOLAK => 'Verifikasi Ditolak',
            self::TERSEDIA => 'Tersedia',
            self::DI_ASSIGN_LT => 'Di-assign (LT)',
            self::DIPINJAM_ST => 'Dipinjam (ST)',
            self::DIPINJAM_SEWA => 'Dipinjam (sewa)',
            self::ASSIGNMENT_TAK_VALID => 'Assignment Tak Valid',
            self::LISENSI_KEDALUWARSA => 'Lisensi Kedaluwarsa',
            self::DIHAPUS => 'Dihapus',
        };
    }
}
