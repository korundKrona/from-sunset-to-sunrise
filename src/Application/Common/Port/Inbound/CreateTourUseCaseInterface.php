<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Inbound;

use App\Application\Common\DTO\CreateTourCommand;
use App\Application\Common\DTO\TourResponseDTO;

interface CreateTourUseCaseInterface
{
    public function execute(CreateTourCommand $command): TourResponseDTO;
}
