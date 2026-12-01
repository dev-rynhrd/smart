<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ActualDatabaseSeeder extends Seeder
{
    /**
     * Run the complete production actual database seeds.
     * Order:
     * 1. Master Data (Categories, Types, UOMs, Brands, Vendors, Organizers, Locations)
     * 2. Inventory Data (Models, Lots, Assets)
     * 3. Active Assignment / Borrowing Requests (LT & ST)
     * 4. Historical (Returned) Assignment / Borrowing Requests (LT & ST)
     */
    public function run(): void
    {
        $this->call([
            ActualMasterSeeder::class,
            ActualInventorySeeder::class,
            ActualActiveRequestSeeder::class,
            ActualHistoricalRequestSeeder::class,
        ]);
    }
}
