<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TripOrderResponse;

interface GetTripOrderUseCaseInterface
{
    public function execute(string $inviteCode): TripOrderResponse;
}
