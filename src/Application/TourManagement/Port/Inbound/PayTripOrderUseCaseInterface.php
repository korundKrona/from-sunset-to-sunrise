<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TripOrderResponse;

interface PayTripOrderUseCaseInterface
{
    public function execute(string $inviteCode, string $mode = 'full', ?int $participantId = null): TripOrderResponse;
}
