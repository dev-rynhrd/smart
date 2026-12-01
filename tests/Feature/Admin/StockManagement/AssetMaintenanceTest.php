<?php

namespace Tests\Feature\Admin\StockManagement;

use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetLifecycle;
use App\Models\Inventory\AssetMaintenance;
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

class AssetMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $regularUser;
    protected Asset $asset;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Roles & Permissions setup
        $perm = Permission::firstOrCreate(
            ['name' => 'inventory.maintenance'],
            ['label' => 'Record and Manage Asset Maintenance History', 'group' => 'inventory']
        );
        $adminRole = Role::firstOrCreate(['name' => 'admin_cfs'], ['label' => 'Admin CFS']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);

        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('admin_cfs');

        $this->regularUser = User::factory()->create();

        // 2. Asset test fixture
        $organizer = Organizer::firstOrCreate(['name' => 'IT Dept'], ['code' => 'IT']);
        $category = Category::firstOrCreate(['name' => 'Computer'], ['code' => 'COMP']);
        $type = Type::firstOrCreate(['name' => 'Laptop', 'category_id' => $category->id], ['code' => 'LP']);
        $brand = Brand::firstOrCreate(['name' => 'Lenovo']);
        $uom = Uom::firstOrCreate(['name' => 'Unit']);
        $location = Location::firstOrCreate(['name' => 'Server Room'], ['full_name' => 'Server Room HQ']);

        $model = InventoryModel::create([
            'number' => 'MDL-TEST-001',
            'name' => 'ThinkPad P1',
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
            'is_consumable' => false,
        ]);

        $lot = Lot::create([
            'number' => 'LOT-2026-999',
            'model_id' => $model->id,
            'organizer_id' => $organizer->id,
            'condition' => 'bagus',
            'classification' => 'aset',
            'borrowing_type' => 'st',
            'burden' => 'corporate',
            'purchase_grant_date' => now(),
        ]);

        $this->asset = Asset::create([
            'number' => 'AST-TEST-00001',
            'lot_id' => $lot->id,
            'location_id' => $location->id,
            'active_status' => 'aktif',
            'status' => 'tersedia',
            'condition' => 'bagus',
            'classification' => 'aset',
            'borrowing_type' => 'st',
            'burden' => 'corporate',
        ]);
    }

    public function test_user_without_maintenance_permission_cannot_access_or_submit_maintenance(): void
    {
        config(['app.disable_test_admin_bypass' => true]);

        // 1. GET maintenances list
        $response = $this->actingAs($this->regularUser)->getJson(
            route('smart.inventory.assets.maintenances.index', $this->asset->id)
        );
        $response->assertForbidden();

        // 2. POST maintenance
        $postResponse = $this->actingAs($this->regularUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'smart',
                'type' => 'preventive',
                'user_id' => $this->regularUser->id,
                'date' => now()->format('Y-m-d'),
                'cost' => 50000,
                'problem' => 'Routine cleaning',
                'solution' => 'Dust removal and thermal paste reapplication',
                'condition' => 'tidak_berubah',
            ]
        );
        $postResponse->assertForbidden();
    }

    public function test_admin_can_submit_maintenance_with_source_smart_and_unchanged_condition(): void
    {
        $payload = [
            'source' => 'smart',
            'type' => 'preventive',
            'user_id' => $this->regularUser->id,
            'date' => '2026-11-04',
            'cost' => 150000,
            'problem' => 'Pembersihan kipas berkala dan pengecekan baterai',
            'solution' => 'Kipas dibersihkan dan pasta prosesor diganti baru',
            'condition' => 'tidak_berubah',
        ];

        $initialConditionCount = AssetLifecycle::where('asset_id', $this->asset->id)
            ->where('action_type', 'perubahan_kondisi')
            ->count();

        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            $payload
        );

        $response->assertStatus(201);
        $response->assertJson([
            'message' => 'Riwayat perawatan berhasil disimpan.',
            'asset_condition' => 'bagus',
            'maintenance' => [
                'type' => 'preventive',
                'source' => 'smart',
                'reference' => null,
                'cost' => 150000,
            ],
        ]);

        $this->assertDatabaseHas('asset_maintenances', [
            'asset_id' => $this->asset->id,
            'maintainer_id' => $this->adminUser->id,
            'user_id' => $this->regularUser->id,
            'type' => 'preventive',
            'source' => 'smart',
            'cost' => 150000,
            'problem' => 'Pembersihan kipas berkala dan pengecekan baterai',
        ]);

        // Condition after maintenance was 'Tidak Berubah', asset condition remains 'bagus'
        $this->assertEquals('bagus', $this->asset->fresh()->condition);

        // Crucial requirement: No condition change log should be created
        $finalConditionCount = AssetLifecycle::where('asset_id', $this->asset->id)
            ->where('action_type', 'perubahan_kondisi')
            ->count();
        $this->assertEquals($initialConditionCount, $finalConditionCount);

        // A 'pemeliharaan' lifecycle log must be created
        $this->assertDatabaseHas('asset_lifecycles', [
            'asset_id' => $this->asset->id,
            'action_type' => 'pemeliharaan',
            'actor_id' => $this->adminUser->id,
        ]);
    }

    public function test_condition_unchanged_when_same_as_before_even_if_explicitly_selected(): void
    {
        // Current condition is 'bagus'. Admin explicitly selects 'bagus'.
        $this->assertEquals('bagus', $this->asset->condition);

        $initialConditionCount = AssetLifecycle::where('asset_id', $this->asset->id)
            ->where('action_type', 'perubahan_kondisi')
            ->count();

        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'smart',
                'type' => 'preventive',
                'user_id' => $this->regularUser->id,
                'date' => '2026-11-04',
                'cost' => 50000,
                'problem' => 'Pengecekan rutin kabel adaptor',
                'solution' => 'Kabel adaptor masih berfungsi dengan baik',
                'condition' => 'bagus',
            ]
        );

        $response->assertStatus(201);

        // No condition change log should be created
        $finalConditionCount = AssetLifecycle::where('asset_id', $this->asset->id)
            ->where('action_type', 'perubahan_kondisi')
            ->count();
        $this->assertEquals($initialConditionCount, $finalConditionCount);
    }

    public function test_condition_updates_and_logs_when_condition_changes_from_rusak_to_bagus(): void
    {
        // Set asset condition to 'rusak'
        $this->asset->condition = 'rusak';
        $this->asset->save();

        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'tisu',
                'reference' => 'TISU-2026-888',
                'type' => 'corrective',
                'user_id' => $this->regularUser->id,
                'date' => '2026-11-04',
                'cost' => 450000,
                'problem' => 'Keyboard beberapa tombol tidak responsif',
                'solution' => 'Penggantian modul keyboard dengan part original baru',
                'condition' => 'bagus',
            ]
        );

        $response->assertStatus(201);
        $this->assertEquals('bagus', $this->asset->fresh()->condition);

        // Separate 'perubahan_kondisi' log for 'bagus' is suppressed; consolidated into 'pemeliharaan' note
        $this->assertDatabaseMissing('asset_lifecycles', [
            'asset_id' => $this->asset->id,
            'action_type' => 'perubahan_kondisi',
            'condition' => 'bagus',
        ]);

        // Pemeliharaan lifecycle was recorded with consolidated condition change note
        $this->assertDatabaseHas('asset_lifecycles', [
            'asset_id' => $this->asset->id,
            'action_type' => 'pemeliharaan',
            'condition' => 'bagus',
        ]);

        $lifecycle = AssetLifecycle::where('asset_id', $this->asset->id)
            ->where('action_type', 'pemeliharaan')
            ->latest('id')
            ->first();
        $this->assertStringContainsString('Kondisi setelah perawatan berubah dari Rusak menjadi Bagus.', $lifecycle->note);
    }

    public function test_reference_is_required_when_source_is_tisu(): void
    {
        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'tisu',
                'reference' => '',
                'type' => 'preventive',
                'user_id' => $this->regularUser->id,
                'date' => '2026-11-04',
                'cost' => 10000,
                'problem' => 'Test',
                'solution' => 'Test',
                'condition' => 'tidak_berubah',
            ]
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['reference']);
    }

    public function test_proof_file_can_be_uploaded_with_maintenance(): void
    {
        Storage::fake('local');

        $file = UploadedFile::fake()->create('nota_perawatan.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'smart',
                'type' => 'corrective',
                'user_id' => $this->regularUser->id,
                'date' => '2026-11-04',
                'cost' => 200000,
                'problem' => 'Ganti baterai CMOS',
                'solution' => 'Baterai CMOS baru dipasang',
                'condition' => 'tidak_berubah',
                'proof_file' => $file,
            ]
        );

        $response->assertStatus(201);
        $maintenance = AssetMaintenance::where('asset_id', $this->asset->id)->latest('id')->first();
        $this->assertNotNull($maintenance->image_url);
        Storage::disk('local')->assertExists($maintenance->image_url);
    }

    public function test_maintenance_history_list_returns_properly_ordered_records(): void
    {
        AssetMaintenance::create([
            'asset_id' => $this->asset->id,
            'maintainer_id' => $this->adminUser->id,
            'user_id' => $this->regularUser->id,
            'type' => 'preventive',
            'source' => 'smart',
            'cost' => 10000,
            'problem' => 'P1',
            'solution' => 'S1',
            'date' => '2026-10-01',
        ]);

        AssetMaintenance::create([
            'asset_id' => $this->asset->id,
            'maintainer_id' => $this->adminUser->id,
            'user_id' => $this->regularUser->id,
            'type' => 'corrective',
            'source' => 'tisu',
            'reference' => 'REF-02',
            'cost' => 20000,
            'problem' => 'P2',
            'solution' => 'S2',
            'date' => '2026-11-01',
        ]);

        $response = $this->actingAs($this->adminUser)->getJson(
            route('smart.inventory.assets.maintenances.index', $this->asset->id)
        );

        $response->assertOk();
        $maintenances = $response->json('maintenances');
        $this->assertCount(2, $maintenances);
        $this->assertEquals('P2', $maintenances[0]['problem']); // Later date first
        $this->assertEquals('P1', $maintenances[1]['problem']);

        // Assert users list is returned for selection
        $users = $response->json('users');
        $this->assertIsArray($users);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('disallowedStatusesProvider')]
    public function test_cannot_submit_maintenance_for_disallowed_asset_statuses(string $status): void
    {
        $this->asset->update(['status' => $status]);

        $payload = [
            'source' => 'smart',
            'type' => 'preventive',
            'user_id' => $this->regularUser->id,
            'date' => '2026-11-04',
            'cost' => 150000,
            'problem' => 'Kipas berisik',
            'solution' => 'Bersihkan kipas',
            'condition' => 'tidak_berubah',
        ];

        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            $payload
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['asset']);
        $this->assertDatabaseMissing('asset_maintenances', [
            'asset_id' => $this->asset->id,
            'problem' => 'Kipas berisik',
        ]);
    }

    public static function disallowedStatusesProvider(): array
    {
        return [
            'dihapus' => ['dihapus'],
            'belum_diverifikasi' => ['belum_diverifikasi'],
            'verifikasi_ditolak' => ['verifikasi_ditolak'],
            'lisensi_kedaluwarsa' => ['lisensi_kedaluwarsa'],
            'Comma-separated with disallowed status' => ['dihapus, pending_dm'],
        ];
    }

    public function test_admin_can_mark_total_damage_after_maintenance_without_triggering_deletion_approval(): void
    {
        $response = $this->actingAs($this->adminUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $this->asset->id),
            [
                'source' => 'smart',
                'type' => 'corrective',
                'user_id' => $this->adminUser->id,
                'date' => '2026-11-17',
                'cost' => 150000,
                'problem' => 'Motherboard mati total',
                'solution' => 'Tidak dapat diperbaiki ekonomis',
                'condition' => 'ditandai_rusak_total',
            ]
        );

        $response->assertStatus(201);
        $this->assertEquals('ditandai_rusak_total', $this->asset->fresh()->condition);
        $this->assertNull($this->asset->fresh()->approval_status);
        $this->assertDatabaseMissing('asset_deletion_approvals', ['asset_id' => $this->asset->id]);
        $this->assertSame(0, $this->adminUser->notifications()->count());
    }

    public function test_organizer_marking_total_damage_notifies_all_admins_of_that_organizer(): void
    {
        $perm = Permission::firstOrCreate(['name' => 'inventory.maintenance'], ['label' => 'Maintain', 'group' => 'inventory']);
        $orgRole = Role::firstOrCreate(['name' => 'organizer_cfs'], ['label' => 'Organizer CFS']);
        $orgRole->permissions()->syncWithoutDetaching([$perm->id]);

        $organizerUser = User::factory()->create(['employee_name' => 'Budi Organizer']);
        $organizerUser->assignRole($orgRole);

        $adminIctRole = Role::firstOrCreate(['name' => 'admin_ict'], ['label' => 'Admin ICT']);
        $adminIct = User::factory()->create();
        $adminIct->assignRole($adminIctRole);

        $cfsOrganizer = Organizer::firstOrCreate(['name' => 'CFS'], ['code' => 'CFS']);
        $lot = Lot::create([
            'number' => 'LOT-2026-CFS',
            'model_id' => $this->asset->lot->model_id,
            'organizer_id' => $cfsOrganizer->id,
            'condition' => 'bagus',
            'classification' => 'aset',
            'borrowing_type' => 'lt',
            'burden' => 'corporate',
            'purchase_grant_date' => now(),
        ]);

        $cfsAsset = Asset::create([
            'number' => 'AST-CFS-99999',
            'lot_id' => $lot->id,
            'location_id' => $this->asset->location_id,
            'active_status' => 'aktif',
            'status' => 'tersedia',
            'condition' => 'rusak',
            'classification' => 'aset',
            'borrowing_type' => 'lt',
            'burden' => 'corporate',
        ]);

        $response = $this->actingAs($organizerUser)->postJson(
            route('smart.inventory.assets.maintenances.store', $cfsAsset->id),
            [
                'source' => 'smart',
                'type' => 'corrective',
                'user_id' => $organizerUser->id,
                'date' => '2026-11-17',
                'cost' => 0,
                'problem' => 'Unit rusak berat',
                'solution' => 'Tandai untuk penghapusan',
                'condition' => 'ditandai_rusak_total',
            ]
        );

        $response->assertStatus(201);
        $this->assertEquals('ditandai_rusak_total', $cfsAsset->fresh()->condition);

        $this->adminUser->refresh();
        $notif = $this->adminUser->notifications()->first();
        $this->assertNotNull($notif);
        $this->assertEquals('/smart/stock-management/non-consumables?search=' . urlencode('AST-CFS-99999'), $notif->data['url']);
        $this->assertEquals('inventory.notification_marked_total_damage_title', $notif->data['title_key']);
        $this->assertEquals('inventory.notification_marked_total_damage_message', $notif->data['message_key']);
        $this->assertStringContainsString('AST-CFS-99999', $notif->data['message']);
        $this->assertStringContainsString('Budi Organizer', $notif->data['message']);

        // admin_ict should not receive CFS notification
        $this->assertSame(0, $adminIct->notifications()->count());
    }

    public function test_manual_edit_cannot_select_ditandai_rusak_total_but_preserves_it_if_already_set(): void
    {
        $managePerm = Permission::firstOrCreate(['name' => 'inventory.manage'], ['label' => 'Manage Inventory', 'group' => 'inventory']);
        $this->adminUser->roles()->first()->permissions()->syncWithoutDetaching([$managePerm->id]);

        $response = $this->actingAs($this->adminUser)->put(route('smart.inventory.assets.update', $this->asset), [
            'number' => $this->asset->number,
            'lot_id' => $this->asset->lot_id,
            'location_id' => $this->asset->location_id,
            'status' => $this->asset->status,
            'condition' => 'ditandai_rusak_total',
            'borrowing_type' => $this->asset->borrowing_type,
            'classification' => $this->asset->classification,
        ]);

        $response->assertSessionHasErrors(['condition']);
        $this->assertEquals('bagus', $this->asset->fresh()->condition);

        // Once set via maintenance, editing other fields preserves it
        $this->asset->update(['condition' => 'ditandai_rusak_total']);
        $updateOther = $this->actingAs($this->adminUser)->put(route('smart.inventory.assets.update', $this->asset), [
            'number' => $this->asset->number,
            'lot_id' => $this->asset->lot_id,
            'location_id' => $this->asset->location_id,
            'status' => $this->asset->status,
            'condition' => 'ditandai_rusak_total',
            'borrowing_type' => $this->asset->borrowing_type,
            'classification' => 'inventaris',
        ]);

        $updateOther->assertSessionHasNoErrors();
        $this->assertEquals('inventaris', $this->asset->fresh()->classification);
        $this->assertEquals('ditandai_rusak_total', $this->asset->fresh()->condition);
    }
}
