<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\TourReviewsResponseDTO;

interface GetTourReviewsUseCaseInterface
{
    public function execute(int $tourId, int $page = 1, int $limit = 10): TourReviewsResponseDTO;
}
