<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\TourManagement\Port\Inbound\GetTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class GetTripOrderUseCase implements GetTripOrderUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
    ) {
    }

    public function execute(string $inviteCode): TripOrderResponse
    {
        $tripOrder = $this->tripOrderRepository->findByInviteCode(strtoupper(trim($inviteCode)));
        if ($tripOrder === null) {
            throw TripOrderNotFoundException::withInviteCode($inviteCode);
        }

        return TripOrderResponse::from($tripOrder);
    }
}
