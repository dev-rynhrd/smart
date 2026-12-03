<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ActualInventorySeeder extends Seeder
{
    /**
     * Run the actual Inventory database seeds in relational dependency order.
     * Order:
     * 1. Models (590 items)
     * 2. Lots (599 items)
     * 3. Assets (6,564 items)
     */
    public function run(): void
    {
        $this->call([
            ActualModelSeeder::class,
            ActualLotSeeder::class,
            ActualAssetSeeder::class,
        ]);
    }
}
