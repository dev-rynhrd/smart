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
            'expected_status' => 'tersedia',
            'observed_status' => 'tersedia',
            'expected_condition' => 'bagus',
            'observed_condition' => 'bagus',
            'audited_at' => now(),
        ];
    }
}
