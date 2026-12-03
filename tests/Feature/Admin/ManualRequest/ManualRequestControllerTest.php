<?php

namespace Tests\Feature\Admin\ManualRequest;

use App\Models\HrdOrgchart;
use App\Models\Inventory\Asset;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Brand;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Organizer;
use App\Models\Master\Type;
use App\Models\Master\Uom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManualRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $borrower;
    private User $dm;
    private HrdOrgchart $orgchart;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->dm = User::factory()->create(['employee_id' => 'DM-01', 'active' => 1]);
        $this->orgchart = HrdOrgchart::create([
            'org_code' => 'ORG-CIT20',
            'org_name' => 'Corporate IT',
            'employee_id' => $this->dm->id,
        ]);
        $this->admin = User::factory()->create(['employee_id' => 'ADM-01', 'orgchart_id' => $this->orgchart->id, 'active' => 1]);
        $this->borrower = User::factory()->create(['employee_id' => 'USR-01', 'orgchart_id' => $this->orgchart->id, 'active' => 1]);
    }

    public function test_requires_form_file_upload_on_submission(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('smart.requests.manual.store'), [
                'request_type' => 'consumable',
                'user_id' => $this->borrower->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->orgchart->id,
                'date' => '2026-10-27',
                'items' => [
                    ['model_id' => 1, 'quantity' => 1],
                ],
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['form_file']);
    }

    public function test_stores_st_borrowing_and_lt_assignment_via_http_endpoint(): void
    {
        $category = Category::factory()->create(['code' => 'IT', 'name' => 'IT']);
        $brand = Brand::factory()->create(['name' => 'HP']);
        $uom = Uom::factory()->create(['name' => 'Unit']);
        $organizer = Organizer::factory()->create(['name' => 'IT']);
        $location = Location::factory()->create(['name' => 'HQ']);

        $type = Type::factory()->create([
            'category_id' => $category->id,
            'code' => 'LAP',
            'name' => 'Laptop',
            'is_consumable' => false,
        ]);

        $model = InventoryModel::factory()->create([
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
        ]);

        $lot = Lot::factory()->create([
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
        ]);

        $stAsset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'number' => 'AST-HTTP-ST1',
            'status' => 'tersedia',
            'approval_status' => null,
            'borrowing_type' => 'st',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('smart.requests.manual.store'), [
                'request_type' => 'st',
                'user_id' => $this->borrower->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->orgchart->id,
                'reasoning' => 'Client demo',
                'start_date' => '2026-10-27',
                'end_date' => '2026-11-01',
                'form_file' => UploadedFile::fake()->create('form.pdf', 200, 'application/pdf'),
                'handover_method' => 'pickup',
                'handover_location_id' => $location->id,
                'asset_location_id' => $location->id,
                'handover_proof' => UploadedFile::fake()->create('handover.pdf', 200, 'application/pdf'),
                'items' => [
                    [
                        'asset_id' => $stAsset->id,
                        'reasoning' => 'With charger',
                    ],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assets', [
            'id' => $stAsset->id,
            'status' => 'dipinjam_st',
        ]);
        $this->assertDatabaseHas('request_items', [
            'model_id' => $model->id,
            'reasoning' => 'With charger',
            'status' => 'fulfilled',
        ]);
        $this->assertDatabaseHas('request_handovers', [
            'method' => 'pickup',
            'location' => 'HQ',
            'auto_confirmed' => true,
        ]);
    }

    public function test_manual_options_returns_first_active_location_matching_user_orgchart_id(): void
    {
        Location::factory()->create([
            'name' => 'Inactive Dept Room',
            'related_departement' => $this->orgchart->id,
            'is_active' => false,
        ]);

        $firstActive = Location::factory()->create([
            'name' => 'Active Dept Room 1',
            'related_departement' => $this->orgchart->id,
            'is_active' => true,
        ]);

        Location::factory()->create([
            'name' => 'Active Dept Room 2',
            'related_departement' => $this->orgchart->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson("/smart/requests/manual-options?user_id={$this->borrower->id}");

        $response->assertOk()
            ->assertJsonPath('default_asset_location_id', $firstActive->id);
    }

    public function test_requires_asset_location_id_for_st_lt_and_rent_requests(): void
    {
        $location = Location::factory()->create(['name' => 'HQ', 'is_active' => true]);

        foreach (['st', 'lt', 'rent'] as $type) {
            $payload = [
                'request_type' => $type,
                'user_id' => $this->borrower->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->orgchart->id,
                'start_date' => '2026-10-27',
                'form_file' => UploadedFile::fake()->create('form.pdf', 200, 'application/pdf'),
                'handover_method' => 'pickup',
                'handover_location_id' => $location->id,
                'items' => [
                    ['asset_id' => 1],
                ],
            ];
            if (in_array($type, ['st', 'rent'], true)) {
                $payload['end_date'] = '2026-11-01';
            }

            $response = $this->actingAs($this->admin)
                ->postJson(route('smart.requests.manual.store'), $payload);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['asset_location_id']);
        }
    }

    public function test_stores_request_with_asset_location_id_and_logs_pemindahan_after_status_change(): void
    {
        $category = Category::factory()->create(['code' => 'IT2', 'name' => 'IT2']);
        $brand = Brand::factory()->create(['name' => 'Dell']);
        $uom = Uom::factory()->create(['name' => 'Unit']);
        $organizer = Organizer::factory()->create(['name' => 'IT']);
        $sourceLocation = Location::factory()->create(['name' => 'Warehouse', 'is_active' => true]);
        $targetLocation = Location::factory()->create([
            'name' => 'IT Room',
            'related_departement' => $this->orgchart->id,
            'is_active' => true,
        ]);

        $type = Type::factory()->create([
            'category_id' => $category->id,
            'code' => 'LAP2',
            'name' => 'Laptop',
            'is_consumable' => false,
        ]);

        $model = InventoryModel::factory()->create([
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
        ]);

        $lot = Lot::factory()->create([
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
        ]);

        $ltAsset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $sourceLocation->id,
            'number' => 'AST-HTTP-LT1',
            'status' => 'tersedia',
            'approval_status' => null,
            'borrowing_type' => 'lt',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('smart.requests.manual.store'), [
                'request_type' => 'lt',
                'user_id' => $this->borrower->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->orgchart->id,
                'start_date' => '2026-10-27',
                'form_file' => UploadedFile::fake()->create('form.pdf', 200, 'application/pdf'),
                'handover_method' => 'pickup',
                'handover_location_id' => $sourceLocation->id,
                'asset_location_id' => $targetLocation->id,
                'items' => [
                    ['asset_id' => $ltAsset->id],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assets', [
            'id' => $ltAsset->id,
            'status' => 'di_assign_lt',
            'location_id' => $targetLocation->id,
        ]);

        $lifecycles = \App\Models\Inventory\AssetLifecycle::where('asset_id', $ltAsset->id)
            ->orderBy('id')
            ->get();
        $this->assertCount(3, $lifecycles);
        $this->assertEquals('assignment', $lifecycles[1]->action_type);
        $this->assertEquals('di_assign_lt', $lifecycles[1]->status);
        $this->assertNotNull($lifecycles[1]->end_date);

        $this->assertEquals('pemindahan', $lifecycles[2]->action_type);
        $this->assertEquals('di_assign_lt', $lifecycles[2]->status);
        $this->assertEquals($targetLocation->id, $lifecycles[2]->location_id);
        $this->assertNull($lifecycles[2]->end_date);
    }

    public function test_allows_lt_assignment_without_form_file(): void
    {
        $category = Category::factory()->create(['code' => 'IT', 'name' => 'IT']);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $uom = Uom::factory()->create(['name' => 'Unit']);
        $organizer = Organizer::factory()->create(['name' => 'IT']);
        $location = Location::factory()->create(['name' => 'HQ']);

        $type = Type::factory()->create([
            'category_id' => $category->id,
            'code' => 'LAP',
            'name' => 'Laptop',
            'is_consumable' => false,
        ]);

        $model = InventoryModel::factory()->create([
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
            'name' => 'ThinkPad T14',
        ]);

        $lot = Lot::factory()->create([
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
        ]);

        $ltAsset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'number' => 'AST-HTTP-LT-NOFORM',
            'status' => 'tersedia',
            'approval_status' => null,
            'borrowing_type' => 'lt',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('smart.requests.manual.store'), [
                'request_type' => 'lt',
                'user_id' => $this->borrower->id,
                'approver_id' => $this->dm->id,
                'utilization' => 'corporate',
                'org_id' => $this->orgchart->id,
                'start_date' => '2026-10-27',
                'handover_method' => 'pickup',
                'handover_location_id' => $location->id,
                'asset_location_id' => $location->id,
                'items' => [
                    ['asset_id' => $ltAsset->id],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assets', [
            'id' => $ltAsset->id,
            'status' => 'di_assign_lt',
        ]);
        $this->assertDatabaseHas('requests', [
            'user_id' => $this->borrower->id,
            'origin' => 'manual',
            'form_url' => null,
        ]);
    }
}
