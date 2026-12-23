<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\TourManagement\DTO\UpdateTourCommand;

interface UpdateTourUseCaseInterface
{
    public function execute(UpdateTourCommand $command): TourResponseDTO;
}
