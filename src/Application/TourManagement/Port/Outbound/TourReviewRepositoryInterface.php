<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Outbound;

use App\Application\TourManagement\Domain\Model\TourReview;

interface TourReviewRepositoryInterface
{
    /**
     * @return array{items: list<TourReview>, total: int, averageRating: float}
     */
    public function findPaginatedByTourId(int $tourId, int $page, int $limit): array;
}
