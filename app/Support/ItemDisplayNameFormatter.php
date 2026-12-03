<?php

namespace App\Support;

/**
 * Formats consistent item display names across emails and notifications,
 * omitting duplicate brand/model tokens (e.g. "ETAP" + "ETAP" -> "ETAP").
 */
final class ItemDisplayNameFormatter
{
    public static function format(?string $brand, ?string $name, string $fallback = 'Barang'): string
    {
        $cleanBrand = ($brand !== null && trim($brand) !== '' && trim($brand) !== '-') ? trim($brand) : '';
        $cleanName = ($name !== null && trim($name) !== '' && trim($name) !== 'Tidak Spesifik') ? trim($name) : '';

        $parts = [];
        if ($cleanBrand !== '') {
            $parts[] = $cleanBrand;
        }
        if ($cleanName !== '' && ($cleanBrand === '' || mb_strtolower($cleanName) !== mb_strtolower($cleanBrand))) {
            $parts[] = $cleanName;
        }

        return $parts !== [] ? implode(' ', $parts) : $fallback;
    }
}
