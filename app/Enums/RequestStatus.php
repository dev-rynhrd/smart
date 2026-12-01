<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

/**
 * Canonical request lifecycle status values.
 */
enum RequestStatus: string
{
    use HasValues;

    case WAIT = 'wait';
    case APPROVE = 'approve';
    case CONFIRM = 'confirm';
    case MENUNGGU_SERAH_TERIMA = 'menunggu_serah_terima';
    case HANDOVER = 'handover';
    case BORROW = 'borrow';
    case RETURN = 'return';
    case SUCCESS = 'success';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';
    case PENDING = 'pending';
    case PARTIAL = 'partial';
    case DRAFT = 'draft';
}
