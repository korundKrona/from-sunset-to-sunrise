<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Inbound;

use App\Application\Common\DTO\CreateTripOrderCommand;
use App\Application\Common\DTO\TripOrderResponse;

interface CreateTripOrderUseCaseInterface
{
    public function execute(CreateTripOrderCommand $command): TripOrderResponse;
}
