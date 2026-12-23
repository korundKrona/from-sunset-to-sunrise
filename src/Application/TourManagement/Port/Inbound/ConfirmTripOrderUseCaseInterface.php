<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TripOrderResponse;

interface ConfirmTripOrderUseCaseInterface
{
    public function execute(string $inviteCode, int $operatorId): TripOrderResponse;
}
