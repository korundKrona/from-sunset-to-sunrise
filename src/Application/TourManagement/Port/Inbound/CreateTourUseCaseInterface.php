<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\CreateTourCommand;
use App\Application\TourManagement\DTO\TourResponseDTO;

interface CreateTourUseCaseInterface
{
    public function execute(CreateTourCommand $command): TourResponseDTO;
}
