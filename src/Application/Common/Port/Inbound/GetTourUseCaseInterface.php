<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Inbound;

use App\Application\Common\DTO\TourResponseDTO;

interface GetTourUseCaseInterface
{
    public function execute(int $tourId): TourResponseDTO;
}
