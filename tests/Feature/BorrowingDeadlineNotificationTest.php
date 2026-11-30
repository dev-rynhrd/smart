<?php

namespace Tests\Feature;

use App\Mail\BorrowingDeadlineAdminMail;
use App\Mail\BorrowingDeadlineBorrowerMail;
use App\Models\Inventory\Asset;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Brand;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Organizer;
use App\Models\Master\Type;
use App\Models\Master\Uom;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestItem;
use App\Models\Request\RequestStatusLog;
use App\Models\Auth\Role;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Database\Seeders\DummySoftwareShowcaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BorrowingDeadlineNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $adminCfs;
    private User $adminIct;
    private User $borrower;
    private Organizer $orgCfs;
    private Organizer $orgIct;
    private InventoryModel $model;
    private Location $location;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-11-30 08:00:00'));

        $roleCfs = Role::firstOrCreate(['name' => 'admin_cfs'], ['label' => 'Admin CFS']);
        $roleIct = Role::firstOrCreate(['name' => 'admin_ict'], ['label' => 'Admin ICT']);
        $roleUser = Role::firstOrCreate(['name' => 'user'], ['label' => 'User']);

        $this->adminCfs = User::factory()->create([
            'active' => 1,
            'employee_id' => 'TEST-CFS-01',
            'employee_name' => 'CFS Admin',
            'email' => 'cfs-admin@example.com',
        ]);
        $this->adminCfs->roles()->attach($roleCfs->id);

        $this->adminIct = User::factory()->create([
            'active' => 1,
            'employee_id' => 'TEST-ICT-01',
            'employee_name' => 'ICT Admin',
            'email' => 'ict-admin@example.com',
        ]);
        $this->adminIct->roles()->attach($roleIct->id);

        $this->borrower = User::factory()->create([
            'active' => 1,
            'employee_id' => 'TEST-BRW-01',
            'employee_name' => 'Budi Borrower',
            'email' => 'budi.borrower@example.com',
        ]);
        $this->borrower->roles()->attach($roleUser->id);

        $this->orgCfs = Organizer::firstOrCreate(['name' => 'CFS']);
        $this->orgIct = Organizer::firstOrCreate(['name' => 'ICT']);

        $category = Category::factory()->create(['code' => 'HW', 'name' => 'Hardware']);
        $type = Type::factory()->create(['category_id' => $category->id, 'code' => 'LTP', 'is_consumable' => false]);
        $brand = Brand::factory()->create(['name' => 'Dell']);
        $uom = Uom::factory()->create(['name' => 'Unit']);
        $this->model = InventoryModel::factory()->create([
            'type_id' => $type->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
            'name' => 'Latitude 5440',
            'specification' => 'i7 / 16GB',
        ]);
        $this->location = Location::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createBorrowedRequest(
        string $requestNumber,
        string $borrowingType,
        ?Carbon $endDate,
        array $organizers,
        string $status = 'borrow'
    ): SmartRequest {
        $req = SmartRequest::create([
            'request_number' => $requestNumber,
            'user_id' => $this->borrower->id,
            'utilization' => 'corporate',
            'reasoning' => 'Testing borrowing deadline',
            'status' => $status,
        ]);

        if ($borrowingType === 'RENT') {
            RequestStatusLog::create([
                'request_id' => $req->id,
                'status_from' => 'handover',
                'status_to' => 'borrow',
                'changed_by' => $this->adminCfs->id,
                'note' => 'Peminjaman (sewa) dikonfirmasi oleh Admin',
            ]);
        }

        $item = RequestItem::create([
            'request_id' => $req->id,
            'model_id' => $this->model->id,
            'type_id' => $this->model->type_id,
            'quantity_requested' => count($organizers),
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => $endDate,
        ]);

        foreach ($organizers as $idx => $organizer) {
            $lot = Lot::factory()->create([
                'model_id' => $this->model->id,
                'organizer_id' => $organizer->id,
            ]);

            $assetStatus = match ($borrowingType) {
                'RENT' => 'Dipinjam (sewa)',
                'LT' => 'Di-assign (LT)',
                default => 'Dipinjam (ST)',
            };

            $asset = Asset::create([
                'lot_id' => $lot->id,
                'location_id' => $this->location->id,
                'number' => "{$requestNumber}-AST-{$idx}",
                'borrowing_type' => $borrowingType === 'LT' ? 'LT' : 'ST',
                'status' => $assetStatus,
                'condition' => 'Baik',
                'completeness' => 'Lengkap',
            ]);

            RequestFulfillment::create([
                'request_item_id' => $item->id,
                'asset_id' => $asset->id,
                'quantity_fulfilled' => 1,
            ]);
        }

        return $req;
    }

    public function test_all_milestones_trigger_for_st_and_rent_and_non_milestones_are_skipped(): void
    {
        $milestones = [3, 1, 0, -1, -3, -7];
        foreach ($milestones as $i => $offset) {
            $type = $i % 2 === 0 ? 'ST' : 'RENT';
            $this->createBorrowedRequest(
                "REQ-MS-000{$i}",
                $type,
                Carbon::today()->addDays($offset)->setTime(23, 59, 59),
                [$this->orgCfs]
            );
        }

        // Non-milestone days should be skipped
        $this->createBorrowedRequest('REQ-SKP-001', 'ST', Carbon::today()->addDays(2)->setTime(23, 59, 59), [$this->orgCfs]);
        $this->createBorrowedRequest('REQ-SKP-002', 'RENT', Carbon::today()->subDays(2)->setTime(23, 59, 59), [$this->orgCfs]);

        Mail::fake();

        $this->artisan('borrowings:check-deadlines')
            ->assertExitCode(0);

        // 6 milestone requests: 1 borrower email each + 1 adminCfs email each
        Mail::assertSent(BorrowingDeadlineBorrowerMail::class, 6);
        $cfsSentCount = Mail::sent(BorrowingDeadlineAdminMail::class, fn ($m) => $m->hasTo($this->adminCfs->email))->count();
        $this->assertEquals(6, $cfsSentCount);

        // Borrower receives NO in-app notifications in Phase 1
        $this->assertEquals(0, $this->borrower->notifications()->count());

        // CFS Admin receives 6 in-app notifications linking to /smart/requests/<number>
        $this->assertEquals(6, $this->adminCfs->notifications()->count());
        $this->assertEquals(0, $this->adminIct->notifications()->count());

        $firstNotif = $this->adminCfs->notifications()->first();
        $this->assertStringStartsWith('/smart/requests/REQ-MS-000', $firstNotif->data['url']);
        $this->assertArrayHasKey('title_key', $firstNotif->data);
        $this->assertArrayHasKey('message_key', $firstNotif->data);
        $this->assertTrue(\Illuminate\Support\Facades\Lang::has($firstNotif->data['title_key'], 'en'));
        $this->assertTrue(\Illuminate\Support\Facades\Lang::has($firstNotif->data['title_key'], 'id'));
        $this->assertTrue(\Illuminate\Support\Facades\Lang::has($firstNotif->data['message_key'], 'en'));
        $this->assertTrue(\Illuminate\Support\Facades\Lang::has($firstNotif->data['message_key'], 'id'));
    }

    public function test_lt_assignments_and_non_borrow_statuses_are_excluded(): void
    {
        $this->createBorrowedRequest('REQ-LT-01', 'LT', null, [$this->orgCfs]);
        $this->createBorrowedRequest('REQ-WAIT-01', 'ST', Carbon::today()->addDays(1)->setTime(23, 59, 59), [$this->orgCfs], 'wait');
        $this->createBorrowedRequest('REQ-DONE-01', 'ST', Carbon::today()->setTime(23, 59, 59), [$this->orgCfs], 'success');

        Mail::fake();

        $this->artisan('borrowings:check-deadlines')
            ->assertExitCode(0);

        Mail::assertNothingSent();
        $this->assertEquals(0, $this->adminCfs->notifications()->count());
    }

    public function test_mixed_cfs_and_ict_items_notify_both_admin_roles(): void
    {
        $this->createBorrowedRequest(
            'REQ-MIX-001',
            'ST',
            Carbon::today()->addDays(3)->setTime(23, 59, 59),
            [$this->orgCfs, $this->orgIct]
        );

        Mail::fake();

        $this->artisan('borrowings:check-deadlines')
            ->assertExitCode(0);

        Mail::assertSent(BorrowingDeadlineBorrowerMail::class, 1);
        $this->assertEquals(1, Mail::sent(BorrowingDeadlineAdminMail::class, fn ($m) => $m->hasTo($this->adminCfs->email))->count());
        $this->assertEquals(1, Mail::sent(BorrowingDeadlineAdminMail::class, fn ($m) => $m->hasTo($this->adminIct->email))->count());

        $this->assertEquals(1, $this->adminCfs->notifications()->count());
        $this->assertEquals(1, $this->adminIct->notifications()->count());

        Mail::assertSent(BorrowingDeadlineAdminMail::class, function (BorrowingDeadlineAdminMail $mail) {
            return $mail->hasTo($this->adminCfs->email)
                && str_ends_with($mail->actionUrl, '/smart/requests/REQ-MIX-001');
        });
        Mail::assertSent(BorrowingDeadlineAdminMail::class, function (BorrowingDeadlineAdminMail $mail) {
            return $mail->hasTo($this->adminIct->email)
                && str_ends_with($mail->actionUrl, '/smart/requests/REQ-MIX-001');
        });
    }

    public function test_dry_run_and_same_day_idempotency(): void
    {
        $this->createBorrowedRequest(
            'REQ-IDM-001',
            'RENT',
            Carbon::today()->setTime(23, 59, 59),
            [$this->orgIct]
        );

        Mail::fake();

        // Dry run sends nothing
        $this->artisan('borrowings:check-deadlines --dry-run')
            ->assertExitCode(0);
        Mail::assertNothingSent();
        $this->assertEquals(0, $this->adminIct->notifications()->count());

        // First real run sends once
        $this->artisan('borrowings:check-deadlines')
            ->assertExitCode(0);
        Mail::assertSent(BorrowingDeadlineBorrowerMail::class, 1);
        $this->assertEquals(1, Mail::sent(BorrowingDeadlineAdminMail::class, fn ($m) => $m->hasTo($this->adminIct->email))->count());
        $this->assertEquals(1, $this->adminIct->notifications()->count());

        // Second run on the same day skips duplicate
        $this->artisan('borrowings:check-deadlines')
            ->assertExitCode(0);
        Mail::assertSent(BorrowingDeadlineBorrowerMail::class, 1);
        $this->assertEquals(1, Mail::sent(BorrowingDeadlineAdminMail::class, fn ($m) => $m->hasTo($this->adminIct->email))->count());
        $this->assertEquals(1, $this->adminIct->notifications()->count());
    }

    public function test_company_domain_emails_are_blocked_in_non_production_except_target_showcase_admin(): void
    {
        $corpBorrower = User::factory()->create([
            'active' => 1,
            'employee_id' => '998877',
            'email' => 'someone@re.rekayasa.co.id',
        ]);

        $showcaseAdmin = User::factory()->create([
            'active' => 1,
            'employee_id' => DummySoftwareShowcaseSeeder::TARGET_ADMIN_EMPLOYEE_ID,
            'email' => 'muhamad.radifa@re.rekayasa.co.id',
        ]);

        $service = new class extends NotificationService {
            public function checkRecipient(?User $user, ?string $email): bool
            {
                return $this->isAllowedRecipient($user, $email);
            }
        };

        $this->assertFalse($service->checkRecipient($corpBorrower, $corpBorrower->email));
        $this->assertTrue($service->checkRecipient($showcaseAdmin, $showcaseAdmin->email));
        $this->assertTrue($service->checkRecipient($this->borrower, $this->borrower->email));
    }

    public function test_request_detail_only_accepts_request_number_and_enforces_authorization(): void
    {
        $req = $this->createBorrowedRequest(
            'REQ-AUTH-01',
            'ST',
            Carbon::today()->addDays(1)->setTime(23, 59, 59),
            [$this->orgCfs]
        );

        // Numeric ID returns 404
        $this->withoutMiddleware(\App\Http\Middleware\PermissionMiddleware::class)
            ->actingAs($this->adminCfs)
            ->get("/smart/requests/{$req->id}")
            ->assertNotFound();

        // Request number returns 200 for admin
        $this->withoutMiddleware(\App\Http\Middleware\PermissionMiddleware::class)
            ->actingAs($this->adminCfs)
            ->get("/smart/requests/{$req->request_number}")
            ->assertOk();

        // Unauthorized user (even with permission middleware bypassed) receives 403
        Config::set('app.disable_test_admin_bypass', true);
        $stranger = User::factory()->create([
            'active' => 1,
            'employee_id' => 'STRANGER-01',
        ]);

        $this->withoutMiddleware(\App\Http\Middleware\PermissionMiddleware::class)
            ->actingAs($stranger)
            ->get("/smart/requests/{$req->request_number}")
            ->assertForbidden();
    }
}
