<?php

namespace Tests\Unit\Services;

use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Organizer;
use App\Services\LotNumberService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LotNumberServiceTest extends TestCase
{
    use RefreshDatabase;

    private LotNumberService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LotNumberService();
    }

    public function test_generates_chronological_lot_number_within_28_chars(): void
    {
        $model = InventoryModel::factory()->create(['number' => 'ACC-AM-0001']);
        $organizer = Organizer::factory()->create();

        $lot2025 = $this->service->generate($model, Carbon::parse('2025-12-31'));
        $this->assertEquals('LOT-2025-0001-ACC-AM-0001', $lot2025);
        $this->assertLessThanOrEqual(28, strlen($lot2025));

        Lot::factory()->create([
            'number' => $lot2025,
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
            'purchase_grant_date' => '2025-12-31',
        ]);

        $lot2026First = $this->service->generate($model, Carbon::parse('2026-01-05'));
        $this->assertEquals('LOT-2026-0001-ACC-AM-0001', $lot2026First);
        $this->assertLessThanOrEqual(28, strlen($lot2026First));

        Lot::factory()->create([
            'number' => $lot2026First,
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
            'purchase_grant_date' => '2026-01-05',
        ]);

        $lot2026Second = $this->service->generate($model, Carbon::parse('2026-06-15'));
        $this->assertEquals('LOT-2026-0002-ACC-AM-0001', $lot2026Second);

        // Chronological string sorting across years
        $this->assertTrue($lot2025 < $lot2026First);
        $this->assertTrue($lot2026First < $lot2026Second);
    }
}
