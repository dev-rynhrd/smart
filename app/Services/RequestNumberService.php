<?php

namespace App\Services;

use App\Models\Request\Request as SmartRequest;
use Carbon\Carbon;

/**
 * Generates collision-resistant YYYY-MM-XXXX request numbers under row-level locking.
 */
class RequestNumberService
{
    /**
     * Generate the next sequential request number for the current year and month.
     */
    public function generate(): string
    {
        $prefix = Carbon::now()->format('Y-m') . '-';

        $latestRequest = SmartRequest::where('request_number', 'like', $prefix . '%')
            ->orderByDesc('request_number')
            ->lockForUpdate()
            ->first();

        $nextNumber = 1;
        if ($latestRequest) {
            $parts = explode('-', $latestRequest->request_number);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
