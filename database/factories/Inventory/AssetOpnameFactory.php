<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory\AssetOpname>
 */
class AssetOpnameFactory extends Factory
{
    protected $model = AssetOpname::class;

    public function definition(): array
    {
        return [
            'asset_id' => Asset::factory(),
            'auditor_id' => User::factory(),
            'outcome' => AssetOpname::OUTCOME_MATCH,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Tersedia',
            'observed_status' => 'Tersedia',
            'expected_condition' => 'Bagus',
            'observed_condition' => 'Bagus',
            'audited_at' => now(),
        ];
    }
}
