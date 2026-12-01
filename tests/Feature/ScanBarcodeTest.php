<?php

namespace Tests\Feature;

use App\Models\Inventory\Asset;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Category;
use App\Models\Master\Type;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Scan Barcode Feature Tests
 *
 * Verifies guest redirection and authenticated access for the mobile/desktop QR barcode scanning interface.
 */
class ScanBarcodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_scan_barcode_page(): void
    {
        $response = $this->get(route('smart.scan-barcode'));

        $response->assertRedirectContains(route('login'));
    }

    public function test_authenticated_user_can_access_scan_barcode_page(): void
    {
        \App\Models\HrdEmployee::factory()->create(['employee_id' => '255578']);
        /** @var User $user */
        $user = User::factory()->create(['employee_id' => '255578']);

        $response = $this->actingAs($user)->get(route('smart.scan-barcode'));

        $response->assertStatus(200);
    }

    public function test_blocks_scanning_software_category_asset_in_lookup_and_show(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        \App\Models\HrdEmployee::factory()->create(['employee_id' => '255579']);
        /** @var User $user */
        $user = User::factory()->create(['employee_id' => '255579']);
        $user->assignRole('admin_ict');

        $softCat = Category::factory()->create(['code' => 'SOFT', 'name' => 'Software']);
        $softType = Type::factory()->create(['category_id' => $softCat->id, 'is_consumable' => false]);
        $softModel = InventoryModel::factory()->create(['type_id' => $softType->id]);
        $softLot = Lot::factory()->create(['model_id' => $softModel->id]);
        $softAsset = Asset::factory()->create([
            'lot_id' => $softLot->id,
            'number' => 'AST-SOFT-001',
            'active_status' => 'aktif',
            'status' => 'tersedia',
        ]);

        $lookupResp = $this->actingAs($user)->getJson(route('smart.scan.lookup', ['code' => 'ASTSOFT001']));
        $lookupResp->assertStatus(422)->assertJson(['scannable' => false]);

        $showResp = $this->actingAs($user)->get(route('smart.scan', ['asset' => 'ASTSOFT001']));
        $showResp->assertStatus(403);
    }
}
