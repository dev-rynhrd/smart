<?php

namespace Tests\Feature;

use App\Mail\DMBulkAssetDeletionRequest;
use App\Mail\DMUnitActivationRequest;
use App\Mail\DMAssetDeletionRequest;
use App\Mail\ManagerRequestApprovalMail;
use App\Mail\RequesterRequestRejectedMail;
use App\Models\HrdEmployee;
use App\Models\Inventory\AssetDeletionApproval;
use App\Models\Inventory\Barang;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Unit;
use App\Models\Inventory\UnitActivationApproval;
use App\Models\Master\Brand;
use App\Models\Master\Category;
use App\Models\Master\Subcategory;
use App\Models\Master\Uom;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailTemplatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dm_unit_status_request_email_renders_in_english(): void
    {
        $requester = User::factory()->create(['name' => 'Alice Requester']);
        $cat = Category::factory()->create();
        $sub = Subcategory::factory()->create(['category_id' => $cat->id]);
        $brand = Brand::factory()->create(['name' => 'Dell']);
        $barang = Barang::factory()->create([
            'subcategory_id' => $sub->id,
            'brand_id' => $brand->id,
            'name' => 'Monitor 27 inch',
        ]);
        $lot = Lot::factory()->create(['barang_id' => $barang->id]);
        $unit = Unit::factory()->create([
            'lot_id' => $lot->id,
            'number' => 'AST-DEL-001',
            'condition' => 'Good',
        ]);

        $approval = AssetDeletionApproval::create([
            'asset_id' => $unit->id,
            'requester_id' => $requester->id,
            'previous_condition' => 'Good',
            'proposed_condition' => 'Damaged',
            'admin_note' => 'Display cracked during relocation',
            'decision' => 'pending',
            'memo_url' => 'memos/test.pdf',
            'requested_at' => now(),
        ]);

        $mail = new DMAssetDeletionRequest($unit, $approval, 'Jane Manager');
        $this->assertEquals('[SMART] Asset Deletion Approval Request: AST-DEL-001 (Dell Monitor 27 inch)', $mail->envelope()->subject);
        $rendered = $mail->render();

        $this->assertStringContainsString('lang="en"', $rendered);
        $this->assertStringContainsString('Asset Deletion Approval - SMART', $rendered);
        $this->assertStringContainsString('Asset Management & Request Tracking System', $rendered);
        $this->assertStringContainsString('Dear Jane Manager', $rendered);
        $this->assertStringContainsString('An asset deletion request has been submitted below and requires your', $rendered);
        $this->assertStringContainsString('Asset Number', $rendered);
        $this->assertStringContainsString('AST-DEL-001', $rendered);
        $this->assertStringContainsString('Item Name', $rendered);
        $this->assertStringContainsString('Dell Monitor 27 inch', $rendered);
        $this->assertStringContainsString('Asset Location', $rendered);
        $this->assertStringContainsString('Initial Condition', $rendered);
        $this->assertStringContainsString('Proposed Condition', $rendered);
        $this->assertStringContainsString('(Inactive)', $rendered);
        $this->assertStringContainsString('Requested By', $rendered);
        $this->assertStringContainsString('Alice Requester', $rendered);
        $this->assertStringContainsString('Notes', $rendered);
        $this->assertStringContainsString('Display cracked during relocation', $rendered);
        $this->assertStringContainsString('Review & Provide Decision', $rendered);
        $this->assertStringContainsString('If the button above does not work, open the following link in your browser:', $rendered);
        $this->assertStringContainsString('Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.', $rendered);
    }

    public function test_manager_request_approval_email_renders_in_english(): void
    {
        $employee = HrdEmployee::factory()->create(['email' => 'manager@test.com']);
        $manager = User::factory()->create(['name' => 'Bob Manager', 'employee_id' => $employee->employee_id]);
        $requester = User::factory()->create(['name' => 'Charlie Requester']);

        $cat = Category::factory()->create();
        $sub = Subcategory::factory()->create(['category_id' => $cat->id, 'name' => 'Laptops', 'is_consumable' => false]);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $uom = Uom::factory()->create(['name' => 'Unit']);
        $barang = Barang::factory()->create([
            'subcategory_id' => $sub->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
            'name' => 'ThinkPad T14',
            'specification' => '16GB RAM, 512GB SSD',
        ]);

        $req = SmartRequest::create([
            'request_number' => 'REQ-0000010',
            'user_id' => $requester->id,
            'approver_id' => $manager->id,
            'utilization' => 'corporate',
            'org_id' => $requester->hrdEmployee->orgchart_id,
            'reasoning' => 'Need laptop for business trip',
            'status' => 'wait',
        ]);

        RequestItem::create([
            'request_id' => $req->id,
            'barang_id' => $barang->id,
            'quantity_requested' => 1,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(5),
        ]);

        $mail = new ManagerRequestApprovalMail($req, $manager, 'peminjaman');
        $this->assertEquals('[SMART] Approval Request: New Borrowing [REQ-0000010]', $mail->envelope()->subject);
        $rendered = $mail->render();

        $this->assertStringContainsString('lang="en"', $rendered);
        $this->assertStringContainsString('Borrowing Approval - SMART', $rendered);
        $this->assertStringContainsString('Stock Management and Request Tracking', $rendered);
        $this->assertStringContainsString('Dear Bob Manager', $rendered);
        $this->assertStringContainsString('There is a new <strong>borrowing</strong> submitted by <strong>Charlie Requester</strong>', $rendered);
        $this->assertStringContainsString('Request Number', $rendered);
        $this->assertStringContainsString('REQ-0000010', $rendered);
        $this->assertStringContainsString('Type', $rendered);
        $this->assertStringContainsString('Borrowing', $rendered);
        $this->assertStringContainsString('Requester', $rendered);
        $this->assertStringContainsString('Utilization', $rendered);
        $this->assertStringContainsString('Borrowing Period', $rendered);
        $this->assertStringContainsString('Reason', $rendered);
        $this->assertStringContainsString('Need laptop for business trip', $rendered);
        $this->assertStringContainsString('Requested items:', $rendered);
        $this->assertStringContainsString('Item Name', $rendered);
        $this->assertStringContainsString('Category', $rendered);
        $this->assertStringContainsString('Quantity', $rendered);
        $this->assertStringContainsString('Lenovo ThinkPad T14', $rendered);
        $this->assertStringNotContainsString('16GB RAM, 512GB SSD', $rendered);
        $this->assertStringContainsString('Review & Provide Decision', $rendered);
        $this->assertStringContainsString('*This link is secure and valid for 48 hours.', $rendered);
        $this->assertStringContainsString('If the button above does not work or the link has expired', $rendered);
        $this->assertStringContainsString('Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.', $rendered);
    }

    public function test_requester_request_rejected_email_renders_in_english(): void
    {
        $employee = HrdEmployee::factory()->create(['email' => 'manager@test.com']);
        $manager = User::factory()->create(['name' => 'Bob Manager', 'employee_id' => $employee->employee_id]);
        $requester = User::factory()->create(['name' => 'Charlie Requester']);

        $cat = Category::factory()->create();
        $sub = Subcategory::factory()->create(['category_id' => $cat->id, 'name' => 'Supplies', 'is_consumable' => true]);
        $brand = Brand::factory()->create();
        $uom = Uom::factory()->create(['name' => 'Pack']);
        $barang = Barang::factory()->create([
            'subcategory_id' => $sub->id,
            'brand_id' => $brand->id,
            'uom_id' => $uom->id,
            'name' => 'A4 Paper',
        ]);

        $req = SmartRequest::create([
            'request_number' => 'REQ-0000011',
            'user_id' => $requester->id,
            'approver_id' => $manager->id,
            'utilization' => 'corporate',
            'org_id' => $requester->hrdEmployee->orgchart_id,
            'reasoning' => 'Monthly printing stock',
            'status' => 'rejected',
        ]);

        RequestItem::create([
            'request_id' => $req->id,
            'barang_id' => $barang->id,
            'quantity_requested' => 3,
        ]);

        $mail = new RequesterRequestRejectedMail($req, $manager, 'Budget quota exceeded');
        $this->assertEquals('[SMART] Request Request Rejected [REQ-0000011]', $mail->envelope()->subject);
        $rendered = $mail->render();

        $this->assertStringContainsString('lang="en"', $rendered);
        $this->assertStringContainsString('Request Rejected - SMART', $rendered);
        $this->assertStringContainsString('Stock Management and Request Tracking', $rendered);
        $this->assertStringContainsString('Dear Charlie Requester', $rendered);
        $this->assertStringContainsString('Your request with number <strong>REQ-0000011</strong> has been <strong style="color: #dc2626;">rejected</strong> by <strong>Bob Manager</strong>', $rendered);
        $this->assertStringContainsString('Budget quota exceeded', $rendered);
        $this->assertStringContainsString('Request Number', $rendered);
        $this->assertStringContainsString('Type', $rendered);
        $this->assertStringContainsString('Request', $rendered);
        $this->assertStringContainsString('Requester', $rendered);
        $this->assertStringContainsString('Utilization', $rendered);
        $this->assertStringContainsString('Reason for Request', $rendered);
        $this->assertStringContainsString('Requested items:', $rendered);
        $this->assertStringContainsString('Item Name', $rendered);
        $this->assertStringContainsString('Category', $rendered);
        $this->assertStringContainsString('Quantity', $rendered);
        $this->assertStringContainsString('View Request Details', $rendered);
        $this->assertStringContainsString('If the button above does not work, you can view the request details using the following link:', $rendered);
        $this->assertStringContainsString('Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.', $rendered);
    }

    public function test_dm_unit_activation_request_email_renders_in_english(): void
    {
        $requester = User::factory()->create(['name' => 'Alice Requester']);
        $cat = Category::factory()->create();
        $sub = Subcategory::factory()->create(['category_id' => $cat->id]);
        $brand = Brand::factory()->create(['name' => 'Lenovo']);
        $barang = Barang::factory()->create([
            'subcategory_id' => $sub->id,
            'brand_id' => $brand->id,
            'name' => 'ThinkPad T14',
        ]);
        $lot = Lot::factory()->create(['barang_id' => $barang->id]);
        $unit = Unit::factory()->create([
            'lot_id' => $lot->id,
            'number' => '00001-LP-PTRE-26',
            'condition' => 'bagus',
        ]);

        $approval = UnitActivationApproval::create([
            'unit_id' => $unit->id,
            'requester_id' => $requester->id,
            'decision' => 'pending',
            'requested_at' => now(),
            'note' => 'New asset procurement',
        ]);

        $mail = new DMUnitActivationRequest($unit, $approval, 'Jane Manager');
        $this->assertEquals('[SMART] New Asset Validation: 00001-LP-PTRE-26 (Lenovo ThinkPad T14)', $mail->envelope()->subject);

        $rendered = $mail->render();

        $this->assertStringContainsString('lang="en"', $rendered);
        $this->assertStringContainsString('New Asset Validation - SMART', $rendered);
        $this->assertStringContainsString('Asset Management & Request Tracking System', $rendered);
        $this->assertStringContainsString('Dear Jane Manager', $rendered);
        $this->assertStringContainsString('A new asset has been inputted to the system and requires your <strong>validation</strong>.', $rendered);
        $this->assertStringContainsString('Asset Number', $rendered);
        $this->assertStringContainsString('00001-LP-PTRE-26', $rendered);
        $this->assertStringContainsString('Item Name', $rendered);
        $this->assertStringContainsString('Lenovo ThinkPad T14', $rendered);
        $this->assertStringContainsString('Asset Location', $rendered);
        $this->assertStringContainsString('Condition', $rendered);
        $this->assertStringContainsString('Good', $rendered);
        $this->assertStringNotContainsString('bagus', $rendered);
        $this->assertStringNotContainsString('Initial Condition', $rendered);
        $this->assertStringNotContainsString('Proposed Condition', $rendered);
        $this->assertStringContainsString('Created By', $rendered);
        $this->assertStringContainsString('Alice Requester', $rendered);
        $this->assertStringContainsString('Notes', $rendered);
        $this->assertStringContainsString('New asset procurement', $rendered);
        $this->assertStringContainsString('Review & Validate Asset', $rendered);
        $this->assertStringContainsString('/smart/approve-activation?search=' . urlencode('00001-LP-PTRE-26'), $rendered);
        $this->assertStringContainsString('If the button above does not work, open the following link in your browser:', $rendered);
        $this->assertStringContainsString('Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.', $rendered);
    }

    public function test_dm_bulk_asset_deletion_request_email_renders_in_english(): void
    {
        $requester = User::factory()->create(['name' => 'Alice Requester']);
        $sampleAssets = [
            ['number' => 'AST-DEL-001', 'name' => 'Dell Monitor 27 inch', 'location' => 'Main Office - Floor 2'],
            ['number' => 'AST-DEL-002', 'name' => 'Dell Monitor 27 inch', 'location' => 'Main Office - Floor 2'],
        ];

        $mail = new DMBulkAssetDeletionRequest(5, 'rusak_total', $sampleAssets, $requester, 'Jane Manager');
        $this->assertEquals('[SMART] Asset Deletion Batch Approval Request: 5 Units (Rusak Total)', $mail->envelope()->subject);
        $rendered = $mail->render();

        $this->assertStringContainsString('lang="en"', $rendered);
        $this->assertStringContainsString('Asset Deletion Approval - SMART', $rendered);
        $this->assertStringContainsString('Asset Management & Request Tracking System', $rendered);
        $this->assertStringContainsString('Dear Jane Manager', $rendered);
        $this->assertStringContainsString('5 asset deletion requests', $rendered);
        $this->assertStringContainsString('Rusak Total', $rendered);
        $this->assertStringContainsString('Submitted By', $rendered);
        $this->assertStringContainsString('Alice Requester', $rendered);
        $this->assertStringContainsString('AST-DEL-001', $rendered);
        $this->assertStringContainsString('AST-DEL-002', $rendered);
        $this->assertStringContainsString('+ 3 more asset units pending review.', $rendered);
        $this->assertStringContainsString('Review Deletion Approvals', $rendered);
        $this->assertStringContainsString('/smart/approve-deletion', $rendered);
        $this->assertStringContainsString('Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.', $rendered);
    }

    public function test_request_approval_email_shows_consumable_spec_and_deduplicates_brand_equal_to_name(): void
    {
        $employee = HrdEmployee::factory()->create(['email' => 'manager2@test.com']);
        $manager = User::factory()->create(['name' => 'Bob Manager', 'employee_id' => $employee->employee_id]);
        $requester = User::factory()->create(['name' => 'Charlie Requester']);

        $cat = Category::factory()->create();
        $consSub = Subcategory::factory()->create(['category_id' => $cat->id, 'name' => 'Consumables', 'is_consumable' => true]);
        $swSub = Subcategory::factory()->create(['category_id' => $cat->id, 'name' => 'Software', 'is_consumable' => false]);
        $paperBrand = Brand::factory()->create(['name' => 'PaperOne']);
        $etapBrand = Brand::factory()->create(['name' => 'ETAP']);
        $uom = Uom::factory()->create(['name' => 'Pack']);

        $consBarang = Barang::factory()->create([
            'subcategory_id' => $consSub->id,
            'brand_id' => $paperBrand->id,
            'uom_id' => $uom->id,
            'name' => 'A4 Paper',
            'specification' => '80 GSM White',
        ]);
        $swBarang = Barang::factory()->create([
            'subcategory_id' => $swSub->id,
            'brand_id' => $etapBrand->id,
            'uom_id' => $uom->id,
            'name' => 'etap',
            'specification' => null,
        ]);

        $req = SmartRequest::create([
            'request_number' => 'REQ-0000012',
            'user_id' => $requester->id,
            'approver_id' => $manager->id,
            'utilization' => 'corporate',
            'org_id' => $requester->hrdEmployee->orgchart_id,
            'reasoning' => 'Check spec and brand deduplication',
            'status' => 'wait',
        ]);

        RequestItem::create([
            'request_id' => $req->id,
            'barang_id' => $consBarang->id,
            'quantity_requested' => 2,
        ]);
        RequestItem::create([
            'request_id' => $req->id,
            'barang_id' => $swBarang->id,
            'quantity_requested' => 1,
        ]);

        $mail = new ManagerRequestApprovalMail($req, $manager, 'Permintaan');
        $rendered = $mail->render();

        $this->assertStringContainsString('PaperOne A4 Paper', $rendered);
        $this->assertStringContainsString('80 GSM White', $rendered);
        $this->assertStringContainsString('ETAP', $rendered);
        $this->assertStringNotContainsString('ETAP etap', $rendered);
        $this->assertStringNotContainsString('ETAP ETAP', $rendered);
    }
}
