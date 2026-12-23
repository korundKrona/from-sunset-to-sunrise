<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\TourReviewsResponseDTO;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Inbound\GetTourReviewsUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Application\TourManagement\Port\Outbound\TourReviewRepositoryInterface;

final readonly class GetTourReviewsUseCase implements GetTourReviewsUseCaseInterface
{
    public function __construct(
        private TourRepositoryInterface $tourRepository,
        private TourReviewRepositoryInterface $tourReviewRepository,
    ) {
    }

    public function execute(int $tourId, int $page = 1, int $limit = 10): TourReviewsResponseDTO
    {
        if ($this->tourRepository->findById($tourId) === null) {
            throw TourNotFoundException::withId($tourId);
        }

        $page = max(1, $page);
        $limit = max(1, min(50, $limit));

        $result = $this->tourReviewRepository->findPaginatedByTourId($tourId, $page, $limit);

        return TourReviewsResponseDTO::from(
            averageRating: $result['averageRating'],
            total: $result['total'],
            page: $page,
            limit: $limit,
            reviews: $result['items'],
        );
    }
}
