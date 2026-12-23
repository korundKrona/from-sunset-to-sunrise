<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TourResponseDTO;

interface GetTourUseCaseInterface
{
    public function execute(int $tourId): TourResponseDTO;
}
