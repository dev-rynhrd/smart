<?php

namespace Tests\Unit\Actions;

use App\Actions\Inventory\RecordAssetOpname;
use App\Actions\Inventory\ResolveInvalidAssignmentOpname;
use App\Actions\Request\ProcessManualRequest;
use App\Models\HrdOrgchart;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Organizer;
use App\Models\Master\Type;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Unit tests for resolving 'Assignment Tidak Valid' opname follow-ups via reclaim or manual LT request.
 */
class ResolveInvalidAssignmentOpnameTest extends TestCase
{
    use RefreshDatabase;

    private RecordAssetOpname $recordAction;
    private ResolveInvalidAssignmentOpname $resolveAction;
    private ProcessManualRequest $manualRequestAction;
    private User $admin;
    private User $holder;
    private User $dm;
    private HrdOrgchart $org;
    private Location $warehouse;
    private Location $floor2;
    private Asset $asset;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Mail::fake();
        Notification::fake();

        $this->recordAction = app(RecordAssetOpname::class);
        $this->resolveAction = app(ResolveInvalidAssignmentOpname::class);
        $this->manualRequestAction = app(ProcessManualRequest::class);

        $this->dm = User::factory()->create(['employee_name' => 'DM Ops', 'active' => 1]);
        $this->org = HrdOrgchart::create([
            'org_code' => 'ORG-OPS',
            'org_name' => 'Operations',
            'employee_id' => $this->dm->id,
        ]);
        $this->admin = User::factory()->create(['employee_name' => 'Admin', 'active' => 1, 'orgchart_id' => $this->org->id]);
        $this->holder = User::factory()->create(['employee_name' => 'Holder', 'active' => 1, 'orgchart_id' => $this->org->id]);

        $this->warehouse = Location::factory()->create(['name' => 'Gudang']);
        $this->floor2 = Location::factory()->create(['name' => 'Lantai 2']);

        $category = Category::factory()->create(['code' => 'COMP']);
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $organizer = Organizer::factory()->create(['name' => 'CFS']);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $organizer->id]);

        $this->asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $this->warehouse->id,
            'active_status' => 'Aktif',
            'status' => 'Tersedia',
            'condition' => 'Bagus',
            'borrowing_type' => 'LT',
        ]);
    }

    public function test_reclaim_transitions_invalid_assignment_to_tersedia(): void
    {
        $opname = $this->recordAction->execute($this->asset, [
            'location_id' => $this->floor2->id,
            'condition' => 'Bagus',
            'assignment_action' => 'invalid_assignment',
            'observed_holder_id' => $this->holder->id,
        ], $this->admin);

        $this->resolveAction->reclaim($opname, $this->warehouse->id, 'Ditarik kembali ke gudang', $this->admin);

        $this->asset->refresh();
        $opname->refresh();

        $this->assertEquals('Tersedia', $this->asset->status);
        $this->assertEquals($this->warehouse->id, $this->asset->location_id);
        $this->assertEquals(AssetOpname::RESOLUTION_DONE, $opname->resolution_status);
        $this->assertEquals($this->admin->id, $opname->resolved_by);

        $lifecycles = \App\Models\Inventory\AssetLifecycle::where('asset_id', $this->asset->id)->orderBy('id')->get();
        $pemindahanLifecycle = $lifecycles->where('action_type', 'Pemindahan')->last();
        $this->assertNotNull($pemindahanLifecycle);
        $this->assertEquals('Tersedia', $pemindahanLifecycle->status);

        $stockOpnameLifecycle = $lifecycles->where('action_type', 'Stock Opname')->last();
        $this->assertNotNull($stockOpnameLifecycle);
        $this->assertTrue($pemindahanLifecycle->id > $stockOpnameLifecycle->id);
        $this->assertStringStartsWith(
            "Assignment diverifikasi tidak valid dan status aset dikembalikan menjadi 'Tersedia'",
            $stockOpnameLifecycle->note
        );
    }

    public function test_manual_lt_request_resolves_invalid_assignment_opname(): void
    {
        $opname = $this->recordAction->execute($this->asset, [
            'location_id' => $this->floor2->id,
            'condition' => 'Bagus',
            'assignment_action' => 'invalid_assignment',
            'observed_holder_id' => $this->holder->id,
        ], $this->admin);

        $smartRequest = $this->manualRequestAction->execute(
            [
                'request_type' => 'lt',
                'user_id' => $this->holder->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->org->id,
                'handover_method' => 'pickup',
                'handover_location_id' => $this->floor2->id,
                'start_date' => now()->toDateString(),
                'opname_id' => $opname->id,
                'items' => [
                    ['asset_id' => $this->asset->id, 'reasoning' => 'Formalisasi hasil opname'],
                ],
            ],
            UploadedFile::fake()->create('form.pdf', 100, 'application/pdf'),
            $this->admin->id
        );

        $this->asset->refresh();
        $opname->refresh();

        $this->assertEquals('Di-assign (LT)', $this->asset->status);
        $this->assertEquals(AssetOpname::RESOLUTION_DONE, $opname->resolution_status);
        $this->assertEquals($smartRequest->id, $opname->to_request_id);
        $this->assertEquals($opname->id, $smartRequest->opname_id);
    }
}
