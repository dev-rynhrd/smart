<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Smart\Admin\ArchiveController;
use App\Models\HrdOrgchart;
use App\Models\Inventory\Asset;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Organizer;
use App\Models\Master\Type;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestItem;
use App\Models\Request\RequestReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArchiveControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_archive_data_uses_return_completed_at_and_opname_transfer_from_at_for_end_time(): void
    {
        $org = HrdOrgchart::create(['org_code' => 'ORG-ARC', 'org_name' => 'Archive Ops']);
        $user = User::factory()->create(['employee_name' => 'Archive User', 'active' => 1, 'orgchart_id' => $org->id]);
        $location = Location::factory()->create(['name' => 'Gudang']);
        $category = Category::factory()->create(['code' => 'FUR']);
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $organizer = Organizer::factory()->create(['name' => 'CFS']);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $organizer->id]);
        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'active_status' => 'Aktif',
            'status' => 'Tersedia',
            'condition' => 'Bagus',
            'borrowing_type' => 'LT',
        ]);

        $returnAt = now()->subHours(2)->startOfMinute();
        $opnameAt = now()->subHour()->startOfMinute();

        // 1. Completed LT request via RequestReturn
        $reqReturn = SmartRequest::create([
            'request_number' => '112026-9001',
            'user_id' => $user->id,
            'utilization' => 'corporate',
            'org_id' => $org->id,
            'status' => 'success',
        ]);
        $itemReturn = RequestItem::create([
            'request_id' => $reqReturn->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'start_date' => now()->subDays(2),
            'end_date' => null,
            'status' => 'fulfilled',
        ]);
        $ret = RequestReturn::create([
            'request_id' => $reqReturn->id,
            'method' => 'manual',
            'location' => 'Gudang',
            'proof_url' => 'returns/proof.jpg',
            'is_auto_set' => false,
            'completed_at' => $returnAt,
        ]);
        RequestFulfillment::create([
            'request_item_id' => $itemReturn->id,
            'asset_id' => $asset->id,
            'return_id' => $ret->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now()->subDays(2),
        ]);

        // 2. Completed LT request via Opname Transfer
        $reqOpname = SmartRequest::create([
            'request_number' => '112026-9002',
            'user_id' => $user->id,
            'utilization' => 'corporate',
            'org_id' => $org->id,
            'status' => 'success',
        ]);
        $itemOpname = RequestItem::create([
            'request_id' => $reqOpname->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'start_date' => now()->subDays(3),
            'end_date' => null,
            'status' => 'fulfilled',
        ]);
        RequestFulfillment::create([
            'request_item_id' => $itemOpname->id,
            'asset_id' => $asset->id,
            'opname_transfer_from_at' => $opnameAt,
            'quantity_fulfilled' => 1,
            'assigned_at' => now()->subDays(3),
        ]);

        $archive = ArchiveController::getArchiveData()->keyBy('number');

        $this->assertEquals($returnAt->format('d-m-Y H:i'), $archive['112026-9001']['endTime']);
        $this->assertEquals($opnameAt->format('d-m-Y H:i'), $archive['112026-9002']['endTime']);
    }

    public function test_archive_handles_migrated_request_return_with_null_metadata(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create();
        $org = HrdOrgchart::factory()->create();
        $cat = Category::factory()->create(['code' => 'LT']);
        $type = Type::factory()->create(['category_id' => $cat->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $lot = Lot::factory()->create(['model_id' => $model->id]);
        $asset = Asset::factory()->create(['lot_id' => $lot->id, 'borrowing_type' => 'lt']);

        $returnAt = now()->subDay();
        $req = SmartRequest::create([
            'request_number' => '112026-9099',
            'user_id' => $user->id,
            'utilization' => 'corporate',
            'org_id' => $org->id,
            'status' => 'success',
        ]);
        $item = RequestItem::create([
            'request_id' => $req->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'start_date' => now()->subDays(5),
            'end_date' => null,
            'status' => 'fulfilled',
        ]);
        $ret = RequestReturn::create([
            'request_id' => $req->id,
            'admin_id' => $admin->id,
            'method' => null,
            'location' => null,
            'proof_url' => null,
            'is_auto_set' => false,
            'completed_at' => $returnAt,
        ]);
        RequestFulfillment::create([
            'request_item_id' => $item->id,
            'asset_id' => $asset->id,
            'return_id' => $ret->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now()->subDays(5),
        ]);

        $archive = ArchiveController::getArchiveData()->keyBy('number');

        $this->assertArrayHasKey('112026-9099', $archive->toArray());
        $this->assertEquals($returnAt->format('d-m-Y H:i'), $archive['112026-9099']['endTime']);
    }
}
