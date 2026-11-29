<?php

namespace App\Http\Controllers\Smart\Admin\StockManagement;

use App\Actions\Inventory\RecordAssetOpname;
use App\Actions\Inventory\ResolveInvalidAssignmentOpname;
use App\Http\Controllers\Controller;
use App\Http\Requests\Smart\StoreAssetOpnameRequest;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Manages per-asset Stock Opname verification submissions and invalid-assignment follow-up resolutions.
 */
class AssetOpnameController extends Controller
{
    /**
     * Store a newly recorded Stock Opname verification from the QR scanner.
     */
    public function store(StoreAssetOpnameRequest $request, RecordAssetOpname $action): RedirectResponse
    {
        $asset = Asset::findOrFail((int) $request->validated('asset_id'));
        $payload = $request->validated();
        if ($request->hasFile('image_url')) {
            $payload['image_url'] = $request->file('image_url');
        }
        $opname = $action->execute($asset, $payload, $request->user());

        $message = match ($opname->outcome) {
            AssetOpname::OUTCOME_PHYSICAL_UPDATE => __('inventory.opname_recorded_physical'),
            AssetOpname::OUTCOME_UNRECORDED_RETURN => __('inventory.opname_recorded_unrecorded_return'),
            AssetOpname::OUTCOME_INVALID_ASSIGNMENT => __('inventory.opname_recorded_invalid_assignment'),
            AssetOpname::OUTCOME_DIRECT_TRANSFER => __('inventory.opname_recorded_direct_transfer'),
            default => __('inventory.opname_recorded_match'),
        };

        return redirect()->back()->with('success', $message);
    }

    /**
     * Resolve an 'Assignment Tak Valid' opname record by reclaiming the asset to storage.
     */
    public function update(Request $request, AssetOpname $opname, ResolveInvalidAssignmentOpname $action): RedirectResponse
    {
        if (!$request->user()?->hasPermission('inventory.opname.perform')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'action' => ['required', 'string', 'in:reclaim'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $action->reclaim(
            $opname,
            (int) $validated['location_id'],
            $validated['note'] ?? null,
            $request->user()
        );

        return redirect()->back();
    }
}
