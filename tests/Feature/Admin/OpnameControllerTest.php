<?php

namespace Tests\Feature\Admin;

use App\Models\HrdOrgchart;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Organizer;
use App\Models\Master\Type;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestHandover;
use App\Models\Request\RequestItem;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Feature tests for AssetOpnameController, CategoryController policy, ManualRequestCatalog, and RequestDetailController completion.
 */
class OpnameControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $organizer;
    private User $userA;
    private User $userB;
    private Location $warehouse;
    private Location $floor2;
    private Organizer $orgUnit;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        config(['app.disable_test_admin_bypass' => true]);
        Storage::fake('local');
        Mail::fake();
        Notification::fake();

        $dept = HrdOrgchart::create(['org_code' => 'TEST-DEPT', 'org_name' => 'Test Dept']);

        $this->admin = User::factory()->create(['employee_name' => 'Admin CFS', 'email' => 'admin@example.com', 'orgchart_id' => $dept->id, 'active' => 1]);
        $this->admin->syncRoles(['admin_cfs']);

        $this->organizer = User::factory()->create(['employee_name' => 'Organizer CFS', 'email' => 'org@example.com', 'orgchart_id' => $dept->id, 'active' => 1]);
        $this->organizer->syncRoles(['organizer_cfs']);

        $this->userA = User::factory()->create(['employee_name' => 'User A', 'email' => 'a@example.com', 'orgchart_id' => $dept->id, 'active' => 1]);
        $this->userB = User::factory()->create(['employee_name' => 'User B', 'email' => 'b@example.com', 'orgchart_id' => $dept->id, 'active' => 1]);

        $this->warehouse = Location::factory()->create(['name' => 'Gudang']);
        $this->floor2 = Location::factory()->create(['name' => 'Lantai 2']);
        $this->orgUnit = Organizer::factory()->create(['name' => 'CFS']);
    }

    protected function tearDown(): void
    {
        config(['app.disable_test_admin_bypass' => false]);
        parent::tearDown();
    }

    private function createAsset(bool $allowDirectTransfer = true, string $status = 'Tersedia'): Asset
    {
        $category = Category::factory()->create([
            'code' => $allowDirectTransfer ? 'FUR' : 'COMP',
        ]);
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $this->orgUnit->id]);

        return Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $this->warehouse->id,
            'active_status' => 'Aktif',
            'status' => $status,
            'condition' => 'Bagus',
            'borrowing_type' => 'LT',
        ]);
    }

    public function test_organizer_cannot_access_opname_routes(): void
    {
        $asset = $this->createAsset();

        $this->actingAs($this->organizer)
            ->post('/smart/opname', [
                'asset_id' => $asset->id,
                'location_id' => $this->warehouse->id,
                'condition' => 'Bagus',
                'assignment_action' => 'match',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_record_invalid_assignment_and_reclaim_it(): void
    {
        $asset = $this->createAsset(true, 'Tersedia');

        $this->actingAs($this->admin)
            ->post('/smart/opname', [
                'asset_id' => $asset->id,
                'location_id' => $this->floor2->id,
                'condition' => 'Bagus',
                'assignment_action' => 'invalid_assignment',
                'observed_holder_id' => $this->userB->id,
                'note' => 'Dipakai di Lantai 2',
            ])
            ->assertRedirect();

        $asset->refresh();
        $this->assertEquals(Asset::STATUS_INVALID_ASSIGNMENT, $asset->status);

        $opname = AssetOpname::where('asset_id', $asset->id)->firstOrFail();

        // Confirm AssetController::show exposes pending_invalid_opname for DetailAssetModal
        $this->actingAs($this->admin)
            ->getJson("/smart/stock-management/assets/{$asset->id}")
            ->assertOk()
            ->assertJsonPath('pending_invalid_opname.id', $opname->id)
            ->assertJsonPath('pending_invalid_opname.observed_holder_id', $this->userB->id)
            ->assertJsonPath('pending_invalid_opname.observed_location_id', $this->floor2->id);

        // Confirm it appears in manual-catalog when opname_id is passed
        $catalogRes = $this->actingAs($this->admin)
            ->getJson("/smart/requests/manual-catalog?type=lt&opname_id={$opname->id}");
        $catalogRes->assertOk();
        $ids = collect($catalogRes->json('assets'))->pluck('id')->all();
        $this->assertContains($asset->id, $ids);

        // Reclaim via PATCH /smart/opname/{opname}
        $this->actingAs($this->admin)
            ->patch("/smart/opname/{$opname->id}", [
                'action' => 'reclaim',
                'location_id' => $this->warehouse->id,
                'note' => 'Sudah ditarik',
            ])
            ->assertRedirect();

        $asset->refresh();
        $opname->refresh();
        $this->assertEquals('Tersedia', $asset->status);
        $this->assertEquals(AssetOpname::RESOLUTION_DONE, $opname->resolution_status);
    }

    public function test_opname_transferred_lt_request_can_be_returned_via_request_detail(): void
    {
        $asset = $this->createAsset(true, 'Di-assign (LT)');

        $req = SmartRequest::create([
            'request_number' => '112026-0300',
            'user_id' => $this->userA->id,
            'approver_id' => $this->admin->id,
            'utilization' => 'corporate',
            'org_id' => $this->userA->orgchart_id,
            'status' => 'borrow',
            'origin' => SmartRequest::ORIGIN_MANUAL,
            'form_url' => 'request_forms/f.pdf',
        ]);
        $item = RequestItem::create([
            'request_id' => $req->id,
            'type_id' => $asset->lot->model->type_id,
            'model_id' => $asset->lot->model_id,
            'quantity_requested' => 1,
            'start_date' => now()->subDay(),
            'status' => 'fulfilled',
        ]);
        $handover = RequestHandover::create([
            'request_id' => $req->id,
            'method' => 'pickup',
            'scheduled_date' => now()->subDay(),
            'location' => 'Gudang',
            'user_confirmed_at' => now()->subDay(),
            'auto_confirmed' => true,
        ]);
        RequestFulfillment::create([
            'request_item_id' => $item->id,
            'asset_id' => $asset->id,
            'handover_id' => $handover->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now()->subDay(),
        ]);

        // Direct opname transfer from userA -> userB
        $this->actingAs($this->admin)
            ->post('/smart/opname', [
                'asset_id' => $asset->id,
                'location_id' => $this->floor2->id,
                'condition' => 'Bagus',
                'assignment_action' => 'transfer',
                'observed_holder_id' => $this->userB->id,
            ])
            ->assertRedirect();

        $opname = AssetOpname::where('asset_id', $asset->id)->firstOrFail();
        $newReq = SmartRequest::findOrFail($opname->to_request_id);
        $newFulfillment = RequestFulfillment::whereHas('requestItem', fn ($q) => $q->where('request_id', $newReq->id))->firstOrFail();
        $this->assertNull($newFulfillment->handover_id);
        $this->assertNotNull($newFulfillment->opname_transfer_to_at);
        $this->assertDatabaseMissing('request_handovers', ['request_id' => $newReq->id]);

        $this->actingAs($this->admin)
            ->get("/smart/requests/{$newReq->request_number}")
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('request.is_opname_transfer', true)
                ->where('request.handover_location', null)
            );

        $this->actingAs($this->admin)
            ->post("/smart/requests/{$newReq->request_number}/finish-asset/{$newFulfillment->id}", [
                'proof' => UploadedFile::fake()->image('return.jpg'),
                'location_id' => $this->warehouse->id,
            ])
            ->assertRedirect();

        $asset->refresh();
        $newReq->refresh();
        $this->assertEquals('Tersedia', $asset->status);
        $this->assertEquals('success', $newReq->status);
    }
}
