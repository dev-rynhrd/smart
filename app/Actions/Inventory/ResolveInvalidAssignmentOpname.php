<?php

namespace App\Actions\Inventory;

use App\Enums\AssetLifecycleAction;
use App\Enums\AssetStatus;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetLifecycle;
use App\Models\Inventory\AssetOpname;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Resolves 'Assignment Tidak Valid' opname findings when an asset is reclaimed to storage.
 * (Formalizing via Manual LT Request is handled directly inside ProcessManualRequest.)
 */
class ResolveInvalidAssignmentOpname
{
    /**
     * Reclaim the asset back to warehouse storage, transitioning 'Assignment Tidak Valid' -> 'Tersedia'.
     *
     * @throws ValidationException
     */
    public function reclaim(AssetOpname $opname, int $locationId, ?string $note, User $admin): AssetOpname
    {
        return DB::transaction(function () use ($opname, $locationId, $note, $admin) {
            $now = now();

            $lockedOpname = AssetOpname::where('id', $opname->id)->lockForUpdate()->firstOrFail();

            if ($lockedOpname->outcome !== AssetOpname::OUTCOME_INVALID_ASSIGNMENT
                || $lockedOpname->resolution_status !== AssetOpname::RESOLUTION_FOLLOW_UP
            ) {
                throw ValidationException::withMessages([
                    'opname_id' => ['Temuan opname ini bukan Assignment Tak Valid yang menunggu tindak lanjut.'],
                ]);
            }

            $asset = Asset::where('id', $lockedOpname->asset_id)->lockForUpdate()->firstOrFail();

            if ($asset->status !== Asset::STATUS_INVALID_ASSIGNMENT) {
                throw ValidationException::withMessages([
                    'asset_id' => ['Status aset saat ini bukan Assignment Tak Valid.'],
                ]);
            }

            Asset::withoutEvents(function () use ($asset) {
                $asset->update([
                    'status' => AssetStatus::TERSEDIA->value,
                ]);
            });

            AssetLifecycle::where('asset_id', $asset->id)
                ->whereNull('end_date')
                ->update(['end_date' => $now]);

            $trimmedNote = $note ? trim($note) : null;
            $lifecycleNote = "Assignment diverifikasi tidak valid dan status aset dikembalikan menjadi 'Tersedia'"
                . ($trimmedNote ? " Catatan: {$trimmedNote}" : '');

            AssetLifecycle::create([
                'asset_id' => $asset->id,
                'action_type' => AssetLifecycleAction::STOCK_OPNAME->value,
                'status' => AssetStatus::TERSEDIA->value,
                'condition' => $asset->condition,
                'location_id' => $asset->location_id,
                'start_date' => $now,
                'end_date' => null,
                'actor_id' => $admin->id,
                'note' => $lifecycleNote,
                'previous_state' => ['status' => Asset::STATUS_INVALID_ASSIGNMENT],
                'new_state' => ['status' => AssetStatus::TERSEDIA->value, 'location_id' => $locationId, 'opname_id' => $lockedOpname->id],
            ]);

            if ((int) $asset->location_id !== $locationId) {
                $asset->update(['location_id' => $locationId]);
            }

            $lockedOpname->update([
                'observed_location_id' => $locationId,
                'resolution_status' => AssetOpname::RESOLUTION_DONE,
                'resolved_by' => $admin->id,
                'resolved_at' => $now,
                'note' => $trimmedNote ?? $lockedOpname->note,
            ]);

            return $lockedOpname->fresh();
        });
    }
}
