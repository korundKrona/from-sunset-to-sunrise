<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Outbound;

use App\Application\TourManagement\Domain\Model\Tour;

interface TourRepositoryInterface
{
    public function findById(int $id): ?Tour;

    public function save(Tour $tour): Tour;
}
