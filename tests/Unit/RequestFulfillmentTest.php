<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Inventory\Model;
use App\Models\Inventory\Lot;
use App\Models\Inventory\Asset;
use App\Models\Master\Category;
use App\Models\Master\Type;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestHandover;
use App\Models\Request\RequestItem;
use App\Models\Request\RequestReturn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestFulfillmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_request_fulfillment_for_asset_and_consumable(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $type = Type::factory()->create(['category_id' => $category->id, 'is_consumable' => false]);
        $model = Model::factory()->create(['type_id' => $type->id]);
        $lot = Lot::factory()->create(['model_id' => $model->id]);
        $asset = Asset::factory()->create(['lot_id' => $lot->id]);

        $request = SmartRequest::create([
            'request_number' => '0926-0001',
            'user_id' => $user->id,
            'approver_id' => $user->id,
            'utilization' => 'corporate',
            'reasoning' => 'Test reasoning',
            'status' => 'handover',
        ]);

        $requestItem = RequestItem::create([
            'request_id' => $request->id,
            'type_id' => $type->id,
            'model_id' => $model->id,
            'quantity_requested' => 1,
            'status' => 'fulfilled',
        ]);

        $handover = RequestHandover::create([
            'request_id' => $request->id,
            'method' => 'pickup',
            'scheduled_date' => now(),
            'location' => 'Ruang IFS',
            'proof_url' => 'handovers/test_proof.jpg',
        ]);

        $return = RequestReturn::create([
            'request_id' => $request->id,
            'method' => 'pickup',
            'scheduled_date' => now()->addDays(7),
            'location' => 'Ruang IFS',
            'proof_url' => 'returns/test.jpg',
            'is_auto_set' => true,
        ]);

        $fulfillment = RequestFulfillment::create([
            'request_item_id' => $requestItem->id,
            'asset_id' => $asset->id,
            'lot_id' => $lot->id,
            'handover_id' => $handover->id,
            'return_id' => $return->id,
            'quantity_fulfilled' => 1,
            'assigned_at' => now(),
        ]);

        $this->assertDatabaseHas('request_fulfillments', [
            'id' => $fulfillment->id,
            'asset_id' => $asset->id,
            'lot_id' => $lot->id,
            'handover_id' => $handover->id,
            'return_id' => $return->id,
        ]);

        // Relationships on RequestFulfillment
        $this->assertInstanceOf(RequestItem::class, $fulfillment->requestItem);
        $this->assertEquals($requestItem->id, $fulfillment->requestItem->id);

        $this->assertInstanceOf(Asset::class, $fulfillment->asset);
        $this->assertEquals($asset->id, $fulfillment->asset->id);

        $this->assertInstanceOf(Lot::class, $fulfillment->lot);
        $this->assertEquals($lot->id, $fulfillment->lot->id);

        $this->assertInstanceOf(RequestHandover::class, $fulfillment->handover);
        $this->assertEquals($handover->id, $fulfillment->handover->id);

        $this->assertInstanceOf(RequestReturn::class, $fulfillment->return);
        $this->assertEquals($return->id, $fulfillment->return->id);

        // Inverse Relationships
        $this->assertTrue($requestItem->fulfillments->contains($fulfillment));
        $this->assertTrue($asset->fulfillments->contains($fulfillment));
        $this->assertTrue($lot->fulfillments->contains($fulfillment));
        $this->assertTrue($handover->fulfillments->contains($fulfillment));
        $this->assertTrue($return->fulfillments->contains($fulfillment));

        // Opname transfer timestamp helpers
        $opnameFulfillment = RequestFulfillment::create([
            'request_item_id' => $requestItem->id,
            'asset_id' => $asset->id,
            'opname_transfer_to_at' => now(),
            'quantity_fulfilled' => 1,
            'assigned_at' => now(),
        ]);
        $this->assertTrue($opnameFulfillment->isHandedOver());
        $this->assertFalse($opnameFulfillment->isReturned());
        $this->assertTrue(RequestFulfillment::where('id', $opnameFulfillment->id)->active()->exists());

        $opnameFulfillment->update(['opname_transfer_from_at' => now()]);
        $opnameFulfillment->refresh();
        $this->assertTrue($opnameFulfillment->isReturned());
        $this->assertNotNull($opnameFulfillment->effective_returned_at);
        $this->assertFalse(RequestFulfillment::where('id', $opnameFulfillment->id)->active()->exists());
    }

    public function test_request_return_allows_nullable_metadata_and_admin_relationships(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create();

        $req = SmartRequest::create([
            'request_number' => 'REQ-NULL-01',
            'user_id' => $user->id,
            'approver_id' => $admin->id,
            'status' => 'success',
        ]);

        $handover = RequestHandover::create([
            'request_id' => $req->id,
            'admin_id' => $admin->id,
            'method' => 'pickup',
            'scheduled_date' => now(),
            'location' => 'Gudang',
        ]);

        $return = RequestReturn::create([
            'request_id' => $req->id,
            'admin_id' => $admin->id,
            'method' => null,
            'scheduled_date' => null,
            'location' => null,
            'proof_url' => null,
            'is_auto_set' => false,
            'completed_at' => now(),
        ]);

        $this->assertNull($return->method);
        $this->assertNull($return->location);
        $this->assertNull($return->proof_url);
        $this->assertEquals($admin->id, $return->admin_id);
        $this->assertInstanceOf(User::class, $return->admin);
        $this->assertEquals($admin->id, $return->admin->id);

        $this->assertEquals($admin->id, $handover->admin_id);
        $this->assertInstanceOf(User::class, $handover->admin);
        $this->assertEquals($admin->id, $handover->admin->id);
    }
}
