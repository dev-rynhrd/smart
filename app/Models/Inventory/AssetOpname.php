<?php

namespace App\Models\Inventory;

use App\Models\Master\Location;
use App\Models\Request\Request as SmartRequest;
use App\Models\Request\RequestFulfillment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Asset Opname model recording per-asset verification audits, discrepancies, and resolution status.
 */
class AssetOpname extends Model
{
    use HasFactory;

    protected $table = 'asset_opnames';

    public const OUTCOME_MATCH = 'sesuai';
    public const OUTCOME_PHYSICAL_UPDATE = 'perubahan_fisik';
    public const OUTCOME_UNRECORDED_RETURN = 'pengembalian_tidak_tercatat';
    public const OUTCOME_INVALID_ASSIGNMENT = 'assignment_tidak_valid';
    public const OUTCOME_DIRECT_TRANSFER = 'transfer_langsung';

    public const RESOLUTION_DONE = 'selesai';
    public const RESOLUTION_FOLLOW_UP = 'perlu_tindak_lanjut';

    protected $fillable = [
        'asset_id',
        'auditor_id',
        'outcome',
        'resolution_status',
        'expected_status',
        'observed_status',
        'expected_holder_id',
        'observed_holder_id',
        'expected_location_id',
        'observed_location_id',
        'expected_condition',
        'observed_condition',
        'from_fulfillment_id',
        'to_request_id',
        'note',
        'audited_at',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'asset_id' => 'integer',
        'auditor_id' => 'integer',
        'expected_holder_id' => 'integer',
        'observed_holder_id' => 'integer',
        'expected_location_id' => 'integer',
        'observed_location_id' => 'integer',
        'from_fulfillment_id' => 'integer',
        'to_request_id' => 'integer',
        'resolved_by' => 'integer',
        'audited_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    /**
     * The asset verified during this opname record.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    /**
     * The admin/auditor who performed the opname check.
     */
    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    /**
     * The employee expected to hold the asset according to SMART before opname.
     */
    public function expectedHolder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'expected_holder_id');
    }

    /**
     * The employee observed physically holding the asset during opname.
     */
    public function observedHolder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'observed_holder_id');
    }

    /**
     * The asset location recorded in SMART before opname.
     */
    public function expectedLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'expected_location_id');
    }

    /**
     * The asset location observed physically during opname.
     */
    public function observedLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'observed_location_id');
    }

    /**
     * The prior fulfillment closed or targeted by this opname transfer/return.
     */
    public function fromFulfillment(): BelongsTo
    {
        return $this->belongsTo(RequestFulfillment::class, 'from_fulfillment_id');
    }

    /**
     * The LT request created to resolve this opname transfer or invalid assignment.
     */
    public function toRequest(): BelongsTo
    {
        return $this->belongsTo(SmartRequest::class, 'to_request_id');
    }

    /**
     * Requests generated from this opname audit record.
     */
    public function generatedRequests(): HasMany
    {
        return $this->hasMany(SmartRequest::class, 'opname_id');
    }

    /**
     * The user who resolved the opname follow-up item.
     */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * Scope opname records that require Admin follow-up.
     */
    public function scopePendingFollowUp(Builder $query): Builder
    {
        return $query->where('resolution_status', self::RESOLUTION_FOLLOW_UP);
    }

    /**
     * Scope opname records for a specific asset.
     */
    public function scopeForAsset(Builder $query, int $assetId): Builder
    {
        return $query->where('asset_id', $assetId);
    }

    /**
     * Determine whether this opname record is fully resolved.
     */
    public function isResolved(): bool
    {
        return $this->resolution_status === self::RESOLUTION_DONE;
    }

    /**
     * Determine whether this opname record still requires follow-up.
     */
    public function requiresFollowUp(): bool
    {
        return $this->resolution_status === self::RESOLUTION_FOLLOW_UP;
    }
}
