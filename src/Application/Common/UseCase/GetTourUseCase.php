<?php

declare(strict_types=1);

namespace App\Application\Common\UseCase;

use App\Application\Common\DTO\TourResponseDTO;
use App\Application\Common\Exception\TourNotFoundException;
use App\Application\Common\Port\Inbound\GetTourUseCaseInterface;
use App\Application\Common\Port\Outbound\TourRepositoryInterface;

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
