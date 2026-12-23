<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\ListTripOrdersUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class ListTripOrdersUseCase implements ListTripOrdersUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
    ) {
    }

    public function execute(): array
    {
        return array_map(
            static fn (TripOrder $order): TripOrderResponse => TripOrderResponse::from($order),
            $this->tripOrderRepository->findAll(),
        );
    }
}
