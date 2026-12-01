<?php

namespace App\Models\Request;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequestReturn extends Model
{
    protected $table = 'request_returns';

    protected $fillable = [
        'request_id',
        'admin_id',
        'method',
        'scheduled_date',
        'location',
        'proof_url',
        'is_auto_set',
        'completed_at',
    ];

    protected $casts = [
        'admin_id' => 'integer',
        'scheduled_date' => 'datetime',
        'completed_at' => 'datetime',
        'is_auto_set' => 'boolean',
    ];

    /**
     * Format a return method code into a human-readable Indonesian label.
     */
    public static function formatMethod(?string $method, bool $detailedDelivery = false): string
    {
        return match ($method) {
            'self' => 'Kembalikan sendiri',
            'delivery' => $detailedDelivery ? 'Diantar ke GA / IT Support' : 'Diantar',
            'manual' => 'Manual',
            'opname' => 'Asset Opname',
            default => '-',
        };
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function fulfillments(): HasMany
    {
        return $this->hasMany(RequestFulfillment::class, 'return_id');
    }
}
