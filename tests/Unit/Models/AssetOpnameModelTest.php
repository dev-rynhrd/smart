<?php

namespace Tests\Unit\Models;

use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Model as InventoryModel;
use App\Models\Master\Category;
use App\Models\Master\Location;
use App\Models\Master\Type;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestItem;
use App\Models\Request\RequestReturn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit tests for Asset Opname models, relationships, scopes, and helper methods.
 */
class AssetOpnameModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_opname_relationships_scopes_and_helpers(): void
    {
        $auditor = User::factory()->create();
        $expectedHolder = User::factory()->create();
        $observedHolder = User::factory()->create();
        $resolver = User::factory()->create();

        $expectedLoc = Location::factory()->create(['name' => 'Gudang']);
        $observedLoc = Location::factory()->create(['name' => 'Lantai 2']);

        $category = Category::factory()->create();
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = InventoryModel::factory()->create(['type_id' => $type->id]);
        $lot = Lot::factory()->create(['model_id' => $model->id]);
        $asset = Asset::factory()->create([
            'lot_id' => $lot->id,
            'location_id' => $expectedLoc->id,
            'status' => 'Di-assign (LT)',
        ]);

        $originalRequest = SmartRequest::create([
            'request_number' => 'REQ-OP-001',
            'user_id' => $expectedHolder->id,
            'approver_id' => $auditor->id,
            'utilization' => 'corporate',
            'status' => 'borrow',
            'origin' => SmartRequest::ORIGIN_MANUAL,
        ]);

        $requestItem = RequestItem::create([
            'request_id' => $originalRequest->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'start_date' => now(),
            'status' => 'fulfilled',
        ]);

        $fulfillment = RequestFulfillment::create([
            'request_item_id' => $requestItem->id,
            'asset_id' => $asset->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now(),
        ]);

        $opname = AssetOpname::create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_DIRECT_TRANSFER,
            'resolution_status' => AssetOpname::RESOLUTION_DONE,
            'expected_status' => 'Di-assign (LT)',
            'observed_status' => 'Di-assign (LT)',
            'expected_holder_id' => $expectedHolder->id,
            'observed_holder_id' => $observedHolder->id,
            'expected_location_id' => $expectedLoc->id,
            'observed_location_id' => $observedLoc->id,
            'expected_condition' => 'Bagus',
            'observed_condition' => 'Bagus',
            'from_fulfillment_id' => $fulfillment->id,
            'note' => 'Tukar kursi antar staff',
            'audited_at' => now(),
            'resolved_by' => $resolver->id,
            'resolved_at' => now(),
        ]);

        $transferRequest = SmartRequest::create([
            'request_number' => 'REQ-OP-002',
            'user_id' => $observedHolder->id,
            'approver_id' => null,
            'utilization' => 'corporate',
            'status' => 'borrow',
            'origin' => SmartRequest::ORIGIN_OPNAME_TRANSFER,
            'opname_id' => $opname->id,
        ]);

        $opname->update(['to_request_id' => $transferRequest->id]);

        $pendingOpname = AssetOpname::factory()->create([
            'asset_id' => $asset->id,
            'auditor_id' => $auditor->id,
            'outcome' => AssetOpname::OUTCOME_INVALID_ASSIGNMENT,
            'resolution_status' => AssetOpname::RESOLUTION_FOLLOW_UP,
            'audited_at' => now()->addMinute(),
        ]);

        $this->assertTrue($opname->asset->is($asset));
        $this->assertTrue($opname->auditor->is($auditor));
        $this->assertTrue($opname->expectedHolder->is($expectedHolder));
        $this->assertTrue($opname->observedHolder->is($observedHolder));
        $this->assertTrue($opname->expectedLocation->is($expectedLoc));
        $this->assertTrue($opname->observedLocation->is($observedLoc));
        $this->assertTrue($opname->fromFulfillment->is($fulfillment));
        $this->assertTrue($opname->toRequest->is($transferRequest));
        $this->assertTrue($opname->resolver->is($resolver));
        $this->assertTrue($opname->generatedRequests->contains($transferRequest));

        $this->assertTrue($opname->isResolved());
        $this->assertFalse($opname->requiresFollowUp());
        $this->assertFalse($pendingOpname->isResolved());
        $this->assertTrue($pendingOpname->requiresFollowUp());

        $this->assertCount(1, AssetOpname::pendingFollowUp()->get());
        $this->assertTrue(AssetOpname::pendingFollowUp()->first()->is($pendingOpname));
        $this->assertCount(2, AssetOpname::forAsset($asset->id)->get());

        $this->assertCount(2, $asset->opnames);
        $this->assertTrue($asset->latestOpname->is($pendingOpname));
        $this->assertTrue($transferRequest->opname->is($opname));
        $this->assertTrue($transferRequest->isAdminCompletable());
        $this->assertTrue($auditor->opnamesConducted->contains($opname));
    }

    public function test_request_return_allows_nullable_proof_url_for_opname(): void
    {
        $user = User::factory()->create();
        $smartRequest = SmartRequest::create([
            'request_number' => 'REQ-OP-003',
            'user_id' => $user->id,
            'approver_id' => null,
            'utilization' => 'corporate',
            'status' => 'borrow',
            'origin' => SmartRequest::ORIGIN_OPNAME_TRANSFER,
        ]);

        $return = RequestReturn::create([
            'request_id' => $smartRequest->id,
            'method' => 'opname',
            'location' => 'Gudang Pusat',
            'proof_url' => null,
            'is_auto_set' => true,
            'completed_at' => now(),
        ]);

        $this->assertNull($return->proof_url);
        $this->assertEquals('opname', $return->method);
        $this->assertEquals('Assignment Tak Valid', Asset::STATUS_INVALID_ASSIGNMENT);
    }
}
