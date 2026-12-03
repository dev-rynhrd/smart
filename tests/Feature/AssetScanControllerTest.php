<?php

namespace Tests\Feature;

use App\Models\Inventory\Asset;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model;
use App\Models\Master\Type;
use App\Models\Master\Category;
use App\Models\Master\Brand;
use App\Models\Master\Organizer;
use App\Models\Master\Location;
use App\Models\TbProject;
use App\Models\User;
use App\Models\HrdEmployee;
use App\Models\HrdOrgchart;
use App\Models\Inventory\AssetLifecycle;
use App\Models\Inventory\AssetOpname;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AssetScanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scan_page_provides_qc_burden_and_projects(): void
    {
        HrdEmployee::factory()->create(['employee_id' => '255578']);
        /** @var User $user */
        $user = User::factory()->create(['employee_id' => '255578']);

        $category = Category::factory()->create(['name' => 'Elektronik', 'code' => 'ELK']);
        $type = Type::factory()->create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $model = Model::factory()->create([
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'name' => 'ThinkPad T14',
            'specification' => null,
        ]);
        $organizer = Organizer::factory()->create(['name' => 'IT Dept']);
        $lot = Lot::factory()->create([
            'barang_id' => $model->id,
            'organizer_id' => $organizer->id,
        ]);
        $location = Location::factory()->create(['name' => 'Gudang Utama']);
        $project = TbProject::create([
            'no_project' => 'PRJ-2026-001',
            'project_name' => 'Project Alpha',
        ]);

        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'number' => 'AST-2026-0001',
            'specification' => 'Core i7 16GB 512GB Asset',
            'condition' => 'bagus',
            'status' => 'tersedia',
            'qc_pass' => true,
            'last_qc' => now(),
            'burden' => 'project',
            'project_id' => $project->id_project,
            'borrowing_type' => 'lt',
            'classification' => 'aset',
        ]);

        $cleanNumber = preg_replace('/[^a-zA-Z0-9]/', '', (string)$asset->number);

        $response = $this->actingAs($user)->get(route('smart.scan', ['asset' => $cleanNumber]));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Smart/MultiRoles/ScanResult')
            ->has('asset')
            ->where('asset.number', 'AST-2026-0001')
            ->where('asset.specification', 'Core i7 16GB 512GB Asset')
            ->where('asset.qc_pass', true)
            ->where('asset.burden', 'project')
            ->where('asset.project_id', $project->id_project)
            ->where('asset.project_no', 'PRJ-2026-001')
            ->where('asset.project_name', 'Project Alpha')
            ->has('projects')
            ->has('locations')
        );
    }

    public function test_scan_manual_lt_assignment_creates_regular_assignment_without_opname_logging(): void
    {
        $dept = HrdOrgchart::create([
            'org_code' => 'IT-01',
            'org_name' => 'IT Department',
        ]);
        HrdEmployee::factory()->create(['employee_id' => 'ADM-01']);
        $admin = User::factory()->create([
            'employee_id' => 'ADM-01',
            'orgchart_id' => $dept->id,
            'active' => 1,
        ]);
        $borrower = User::factory()->create([
            'employee_id' => 'USR-01',
            'orgchart_id' => $dept->id,
            'active' => 1,
        ]);
        $approver = User::factory()->create([
            'employee_id' => 'DM-01',
            'orgchart_id' => $dept->id,
            'active' => 1,
        ]);

        $category = Category::factory()->create(['name' => 'Elektronik', 'code' => 'ELK']);
        $type = Type::factory()->create(['category_id' => $category->id, 'name' => 'Laptop', 'is_consumable' => false]);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $model = Model::factory()->create(['type_id' => $type->id, 'brand_id' => $brand->id]);
        $organizer = Organizer::factory()->create(['name' => 'IT Dept']);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $organizer->id]);
        $warehouse = Location::factory()->create(['name' => 'Gudang Utama', 'is_active' => true]);
        $targetRoom = Location::factory()->create(['name' => 'Ruang IT', 'is_active' => true]);

        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $warehouse->id,
            'active_status' => 'aktif',
            'status' => 'tersedia',
            'approval_status' => null,
            'condition' => 'bagus',
            'borrowing_type' => 'lt',
        ]);

        $this->actingAs($admin)
            ->post(route('smart.requests.manual.store'), [
                'request_type' => 'lt',
                'user_id' => $borrower->id,
                'approver_id' => $approver->id,
                'utilization' => 'corporate',
                'org_id' => $dept->id,
                'handover_method' => 'pickup',
                'handover_location_id' => $warehouse->id,
                'asset_location_id' => $targetRoom->id,
                'start_date' => '2026-12-03',
                'items' => [
                    ['asset_id' => $asset->id, 'reasoning' => null],
                ],
            ])
            ->assertRedirect();

        $asset->refresh();
        $this->assertEquals('di_assign_lt', $asset->status);
        $this->assertEquals($targetRoom->id, $asset->location_id);
        $this->assertEquals(0, AssetOpname::where('asset_id', $asset->id)->count());
        $this->assertTrue(
            AssetLifecycle::where('asset_id', $asset->id)
                ->where('action_type', 'assignment')
                ->exists()
        );
        $this->assertFalse(
            AssetLifecycle::where('asset_id', $asset->id)
                ->where('action_type', 'stock_opname')
                ->exists()
        );
    }

    public function test_asset_update_blocks_borrowing_type_change_for_invalid_assignment_status(): void
    {
        $category = Category::factory()->create(['name' => 'Elektronik', 'code' => 'ELK']);
        $type = Type::factory()->create(['category_id' => $category->id, 'name' => 'Laptop', 'is_consumable' => false]);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $model = Model::factory()->create(['type_id' => $type->id, 'brand_id' => $brand->id]);
        $organizer = Organizer::factory()->create(['name' => 'IT Dept']);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $organizer->id]);
        $location = Location::factory()->create(['name' => 'Gudang Utama', 'is_active' => true]);

        HrdEmployee::factory()->create(['employee_id' => 'ADM-EDIT']);
        $admin = User::factory()->create(['employee_id' => 'ADM-EDIT', 'active' => 1]);

        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'active_status' => 'aktif',
            'status' => Asset::STATUS_INVALID_ASSIGNMENT,
            'condition' => 'bagus',
            'borrowing_type' => 'lt',
            'classification' => 'aset',
        ]);

        $this->actingAs($admin)
            ->put(route('smart.inventory.assets.update', $asset->id), [
                'number' => $asset->number,
                'lot_id' => $lot->id,
                'location_id' => $location->id,
                'status' => Asset::STATUS_INVALID_ASSIGNMENT,
                'condition' => 'bagus',
                'borrowing_type' => 'st',
                'classification' => 'aset',
                'burden' => 'corporate',
            ])
            ->assertSessionHasErrors(['borrowing_type']);

        $asset->refresh();
        $this->assertEquals('lt', $asset->borrowing_type);
    }
}
