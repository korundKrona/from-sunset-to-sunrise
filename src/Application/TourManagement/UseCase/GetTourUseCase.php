<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Inbound\GetTourUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;

final readonly class GetTourUseCase implements GetTourUseCaseInterface
{
    public function __construct(
        private TourRepositoryInterface $tourRepository,
    ) {
    }

    public function execute(int $tourId): TourResponseDTO
    {
        $tour = $this->tourRepository->findById($tourId);
        if ($tour === null) {
            throw TourNotFoundException::withId($tourId);
        }

        return TourResponseDTO::from($tour);
    }
}
