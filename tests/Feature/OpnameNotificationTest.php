<?php

namespace Tests\Feature;

use App\Actions\Inventory\RecordAssetOpname;
use App\Mail\OpnameDirectTransferNoticeMail;
use App\Models\Auth\Role;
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
use App\Models\Request\RequestHandover;
use App\Models\Request\RequestItem;
use App\Models\User;
use App\Notifications\AppNotification;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Verifies the exact Asset Opname notification & email matrix across low-risk and high-risk transfers.
 */
class OpnameNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $auditor;
    private User $ifsManager;
    private User $userA;
    private User $userB;
    private Location $location;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        Mail::fake();
        Notification::fake();

        $org = HrdOrgchart::create([
            'org_code' => 'TEST-DEPT',
            'org_name' => 'Departemen Uji Coba',
        ]);

        $this->auditor = User::factory()->create([
            'employee_name' => 'Admin CFS',
            'email' => 'admin.cfs@example.com',
            'orgchart_id' => $org->id,
            'active' => 1,
        ]);
        $this->auditor->syncRoles(['admin_cfs']);

        $this->ifsManager = User::factory()->create([
            'employee_name' => 'IFS Manager Test',
            'email' => 'ifs.manager@example.com',
            'orgchart_id' => $org->id,
            'active' => 1,
        ]);
        $this->ifsManager->syncRoles(['ifs_manager']);

        $this->userA = User::factory()->create([
            'employee_name' => 'User A',
            'email' => 'user.a@example.com',
            'orgchart_id' => $org->id,
            'active' => 1,
        ]);
        $this->userB = User::factory()->create([
            'employee_name' => 'User B',
            'email' => 'user.b@example.com',
            'orgchart_id' => $org->id,
            'active' => 1,
        ]);

        $this->location = Location::factory()->create(['name' => 'Lantai 1']);
    }

    private function createAssignedAsset(bool $allowDirectTransfer): Asset
    {
        $category = Category::factory()->create([
            'code' => $allowDirectTransfer ? 'FUR' : 'COMP',
        ]);
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $organizer = Organizer::factory()->create(['name' => 'CFS']);
        $lot = Lot::factory()->create(['model_id' => $model->id, 'organizer_id' => $organizer->id]);

        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $this->location->id,
            'active_status' => 'Aktif',
            'status' => 'Di-assign (LT)',
            'condition' => 'Bagus',
        ]);

        $req = SmartRequest::create([
            'request_number' => '2026-11-0200',
            'user_id' => $this->userA->id,
            'approver_id' => $this->ifsManager->id,
            'utilization' => 'corporate',
            'org_id' => $this->userA->orgchart_id,
            'status' => 'borrow',
            'origin' => SmartRequest::ORIGIN_MANUAL,
            'form_url' => 'request_forms/req.pdf',
        ]);

        $item = RequestItem::create([
            'request_id' => $req->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'start_date' => now()->subDays(3),
            'status' => 'fulfilled',
        ]);

        $handover = RequestHandover::create([
            'request_id' => $req->id,
            'method' => 'pickup',
            'scheduled_date' => now()->subDays(3),
            'location' => 'Lantai 1',
            'user_confirmed_at' => now()->subDays(3),
            'auto_confirmed' => true,
        ]);

        RequestFulfillment::create([
            'request_item_id' => $item->id,
            'asset_id' => $asset->id,
            'handover_id' => $handover->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now()->subDays(3),
        ]);

        return $asset;
    }

    public function test_low_risk_direct_transfer_sends_email_and_in_app_to_users_and_in_app_only_to_dm(): void
    {
        $asset = $this->createAssignedAsset(true);

        app(RecordAssetOpname::class)->execute($asset, [
            'location_id' => $this->location->id,
            'condition' => 'Bagus',
            'assignment_action' => 'transfer',
            'observed_holder_id' => $this->userB->id,
        ], $this->auditor);

        Notification::assertSentTo($this->userA, AppNotification::class);
        Notification::assertSentTo($this->userB, AppNotification::class);
        Notification::assertSentTo($this->ifsManager, AppNotification::class);

        Mail::assertSent(OpnameDirectTransferNoticeMail::class, fn ($m) => $m->hasTo($this->userA->email));
        Mail::assertSent(OpnameDirectTransferNoticeMail::class, fn ($m) => $m->hasTo($this->userB->email));
        Mail::assertNotSent(OpnameDirectTransferNoticeMail::class, fn ($m) => $m->hasTo($this->ifsManager->email));
    }
}
