<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\CreateTripOrderCommand;
use App\Application\TourManagement\DTO\TripOrderResponse;

interface CreateTripOrderUseCaseInterface
{
    public function execute(CreateTripOrderCommand $command): TripOrderResponse;
}
