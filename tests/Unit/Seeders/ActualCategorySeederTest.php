<?php

namespace Tests\Unit\Seeders;

use App\Models\Master\Category;
use Database\Seeders\ActualCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies seeded category risk tiers for Asset Opname direct transfer policy.
 */
class ActualCategorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_actual_category_seeder_seeds_13_categories(): void
    {
        $this->seed(ActualCategorySeeder::class);

        $categories = Category::all()->keyBy('code');

        $this->assertCount(13, $categories);
    }
}
