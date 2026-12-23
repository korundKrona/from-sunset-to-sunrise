<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Enum;

enum TripOrderStatus: string
{
    case COLLECTING_APPROVALS = 'collecting_approvals';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
}
