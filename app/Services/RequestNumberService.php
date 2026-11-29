<?php

namespace App\Services;

use App\Models\Request\Request as SmartRequest;
use Carbon\Carbon;

/**
 * Generates collision-resistant MMYYYY-XXXX request numbers under row-level locking.
 */
class RequestNumberService
{
    /**
     * Generate the next sequential request number for the current month and year.
     */
    public function generate(): string
    {
        $prefix = Carbon::now()->format('mY') . '-';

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
