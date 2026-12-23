<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TripOrderResponse;

interface JoinTripOrderUseCaseInterface
{
    public function execute(
        string $inviteCode,
        string $name,
        ?int $userId = null,
        ?int $pickupPointId = null,
        ?string $passportData = null,
    ): TripOrderResponse;
}
