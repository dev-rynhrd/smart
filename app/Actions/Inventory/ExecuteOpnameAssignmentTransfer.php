<?php

namespace App\Actions\Inventory;

use App\Models\HrdOrgchart;
use App\Models\Inventory\Asset;
use App\Models\Inventory\AssetLifecycle;
use App\Models\Inventory\AssetOpname;
use App\Models\Master\Location;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestAdminConfirmation;
use App\Models\Request\RequestFulfillment;
use App\Models\Request\RequestItem;
use App\Models\Request\RequestStatusLog;
use App\Models\User;
use App\Services\RequestNumberService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Atomically closes the previous user's LT fulfillment and issues a new Opname-backed LT request
 * for the observed holder, preserving RequestItem model_id consistency across same or different models.
 */
class ExecuteOpnameAssignmentTransfer
{
    public function __construct(
        protected RequestNumberService $requestNumberService
    ) {}

    /**
     * Execute the close-and-reissue LT assignment transfer inside a database transaction.
     */
    public function execute(
        AssetOpname $opname,
        Asset $asset,
        User $fromUser,
        User $toUser,
        int $actorAdminId,
        ?int $approverId = null,
        ?int $targetLocationId = null
    ): SmartRequest {
        return DB::transaction(function () use (
            $opname,
            $asset,
            $fromUser,
            $toUser,
            $actorAdminId,
            $approverId,
            $targetLocationId
        ) {
            $now = now();

            $lockedAsset = Asset::with(['lot.model.type', 'location.parent.parent'])
                ->where('id', $asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($targetLocationId !== null && (int) $lockedAsset->location_id !== $targetLocationId) {
                $lockedLocation = Location::with('parent.parent')->find($targetLocationId);
                $locationName = $lockedLocation?->full_name ?? $lockedLocation?->name ?? '-';
            } else {
                $targetLocationId = $lockedAsset->location_id;
                $locationName = $lockedAsset->location?->full_name ?? $lockedAsset->location?->name ?? '-';
            }

            $fromFulfillment = $opname->from_fulfillment_id
                ? RequestFulfillment::with('requestItem.request')
                    ->where('id', $opname->from_fulfillment_id)
                    ->lockForUpdate()
                    ->first()
                : RequestFulfillment::with('requestItem.request')
                    ->where('asset_id', $lockedAsset->id)
                    ->active()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

            if (!$fromFulfillment || $fromFulfillment->isReturned()) {
                throw ValidationException::withMessages([
                    'asset_id' => ['Fulfillment assignment aktif tidak ditemukan atau sudah ditutup.'],
                ]);
            }

            $oldRequest = $fromFulfillment->requestItem?->request;
            if ($oldRequest) {
                $fromFulfillment->update([
                    'opname_transfer_from_at' => $now,
                ]);

                $oldItemIds = $oldRequest->items()->pluck('id');
                $hasRemainingActive = RequestFulfillment::whereIn('request_item_id', $oldItemIds)
                    ->active()
                    ->exists();

                if (!$hasRemainingActive && $oldRequest->status !== 'success') {
                    $oldStatus = $oldRequest->status;
                    $oldRequest->update(['status' => 'success']);

                    RequestStatusLog::create([
                        'request_id' => $oldRequest->id,
                        'status_from' => $oldStatus,
                        'status_to' => 'success',
                        'changed_by' => $actorAdminId,
                        'note' => "Assignment selesai melalui transfer Asset Opname ke {$toUser->name} ({$toUser->employee_id}).",
                        'created_at' => $now,
                    ]);
                }
            }

            AssetLifecycle::where('asset_id', $lockedAsset->id)
                ->whereNull('end_date')
                ->update(['end_date' => $now]);

            $toUser->loadMissing('hrdEmployee.orgchart');
            $orgId = $toUser->hrdEmployee?->orgchart_id ?? $toUser->orgchart_id;
            $resolvedApproverId = $approverId ?? $this->resolveOrgManagerId($orgId);

            $requestNumber = $this->requestNumberService->generate();
            $reasoning = "Transfer Assignment (LT) hasil Asset Opname dari {$fromUser->name} ({$fromUser->employee_id}).";

            $newRequest = SmartRequest::create([
                'request_number' => $requestNumber,
                'user_id' => $toUser->id,
                'approver_id' => $resolvedApproverId,
                'utilization' => 'corporate',
                'org_id' => $orgId,
                'project_id' => null,
                'reasoning' => $reasoning,
                'form_url' => null,
                'status' => 'borrow',
                'origin' => SmartRequest::ORIGIN_OPNAME_TRANSFER,
                'opname_id' => $opname->id,
            ]);

            $model = $lockedAsset->lot?->model;
            $newItem = RequestItem::create([
                'request_id' => $newRequest->id,
                'type_id' => $model?->type_id,
                'model_id' => $model?->id,
                'quantity_requested' => 1,
                'start_date' => $now,
                'end_date' => null,
                'reasoning' => $opname->note,
                'status' => 'fulfilled',
            ]);

            $newFulfillment = RequestFulfillment::create([
                'request_item_id' => $newItem->id,
                'asset_id' => $lockedAsset->id,
                'lot_id' => null,
                'handover_id' => null,
                'opname_transfer_to_at' => $now,
                'quantity_fulfilled' => 1,
                'assigned_at' => $now,
            ]);

            RequestAdminConfirmation::create([
                'request_id' => $newRequest->id,
                'admin_id' => $actorAdminId,
                'action' => 'confirm',
                'note' => $reasoning,
                'decided_at' => $now,
            ]);

            RequestStatusLog::create([
                'request_id' => $newRequest->id,
                'status_from' => 'draft',
                'status_to' => 'borrow',
                'changed_by' => $actorAdminId,
                'note' => $reasoning,
                'created_at' => $now,
            ]);

            Asset::withoutEvents(function () use ($lockedAsset, $targetLocationId) {
                $lockedAsset->update([
                    'status' => 'Di-assign (LT)',
                    'approval_status' => null,
                    'location_id' => $targetLocationId,
                ]);
            });

            AssetLifecycle::create([
                'asset_id' => $lockedAsset->id,
                'request_id' => $newRequest->id,
                'fulfillment_id' => $newFulfillment->id,
                'action_type' => 'Assignment',
                'status' => 'Di-assign (LT)',
                'condition' => $lockedAsset->condition ?? 'Bagus',
                'location_id' => $targetLocationId,
                'start_date' => $now,
                'end_date' => null,
                'actor_id' => $toUser->id,
                'note' => "Transfer Assignment (LT) {$requestNumber} hasil Stock Opname dari {$fromUser->name} ({$fromUser->employee_id}) ke {$toUser->name} ({$toUser->employee_id}).",
                'previous_state' => [
                    'status' => 'Di-assign (LT)',
                    'holder_id' => $fromUser->id,
                    'request_id' => $oldRequest?->id,
                ],
                'new_state' => [
                    'status' => 'Di-assign (LT)',
                    'holder_id' => $toUser->id,
                    'request_id' => $newRequest->id,
                    'opname_id' => $opname->id,
                    'auditor_id' => $actorAdminId,
                    'approver_id' => $resolvedApproverId,
                ],
            ]);

            $opname->update([
                'to_request_id' => $newRequest->id,
                'resolution_status' => AssetOpname::RESOLUTION_DONE,
                'resolved_by' => $actorAdminId,
                'resolved_at' => $now,
            ]);

            return $newRequest;
        });
    }

    private function resolveOrgManagerId(?int $orgId): ?int
    {
        if (!$orgId) {
            return null;
        }

        $org = HrdOrgchart::find($orgId);
        if (!$org) {
            return null;
        }

        if ($org->employee_id) {
            $manager = User::where('id', $org->employee_id)
                ->orWhere('employee_id', (string) $org->employee_id)
                ->first();

            return $manager?->id;
        }

        return null;
    }
}
