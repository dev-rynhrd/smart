<?php

namespace App\Services;

use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use Carbon\Carbon;

/**
 * Generates chronological, collision-resistant LOT-{YYYY}-{0001}-{MODEL_CODE} lot numbers.
 */
class LotNumberService
{
    /**
     * Generate the next sequential LOT number for the given model and year.
     */
    public function generate(InventoryModel $model, Carbon $date): string
    {
        $yyyy = $date->format('Y');
        $modelCode = trim($model->number);

        $existing = Lot::where('number', 'like', "LOT-{$yyyy}-%-{$modelCode}")
            ->lockForUpdate()
            ->pluck('number');

        $max = 0;
        foreach ($existing as $num) {
            $parts = explode('-', $num);
            if (
                count($parts) >= 4
                && $parts[0] === 'LOT'
                && $parts[1] === $yyyy
                && is_numeric($parts[2])
                && implode('-', array_slice($parts, 3)) === $modelCode
            ) {
                $val = (int) $parts[2];
                if ($val > $max) {
                    $max = $val;
                }
            }
        }

        return sprintf('LOT-%s-%04d-%s', $yyyy, $max + 1, $modelCode);
    }
}
