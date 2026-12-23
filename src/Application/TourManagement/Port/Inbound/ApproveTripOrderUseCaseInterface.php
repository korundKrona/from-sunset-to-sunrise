<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TripOrderResponse;

interface ApproveTripOrderUseCaseInterface
{
    public function execute(
        string $inviteCode,
        int $participantId,
        ?int $pickupPointId = null,
        ?string $customPickupCity = null,
        ?float $lat = null,
        ?float $lng = null,
    ): TripOrderResponse;
}
