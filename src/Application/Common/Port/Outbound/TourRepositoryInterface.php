<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Outbound;

use App\Application\Common\Domain\Model\Tour;

interface TourRepositoryInterface
{
    public function findById(int $id): ?Tour;

    public function save(Tour $tour): Tour;
}
