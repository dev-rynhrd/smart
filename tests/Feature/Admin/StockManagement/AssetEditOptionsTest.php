<?php

namespace Tests\Feature\Admin\StockManagement;

use App\Models\Auth\Permission;
use App\Models\Auth\Role;
use App\Models\Master\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetEditOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_admin_can_fetch_lazy_edit_options(): void
    {
        $perm = Permission::firstOrCreate(
            ['name' => 'inventory.manage'],
            ['label' => 'Manage Inventory', 'group' => 'inventory']
        );
        $adminRole = Role::firstOrCreate(['name' => 'admin_cfs'], ['label' => 'Admin CFS']);
        $adminRole->permissions()->syncWithoutDetaching([$perm->id]);

        $admin = User::factory()->create();
        $admin->assignRole('admin_cfs');

        Location::create([
            'name' => 'HQ Building',
            'type' => 'Building',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->getJson('/smart/stock-management/assets/edit-options');

        $response->assertOk()
            ->assertJsonStructure(['locations', 'projects', 'users']);
        $this->assertNotEmpty($response->json('locations'));
    }

    public function test_unauthorized_user_cannot_fetch_edit_options(): void
    {
        config(['app.disable_test_admin_bypass' => true]);
        Permission::firstOrCreate(
            ['name' => 'inventory.manage'],
            ['label' => 'Manage Inventory', 'group' => 'inventory']
        );
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/smart/stock-management/assets/edit-options');

        $response->assertForbidden();
    }
}
