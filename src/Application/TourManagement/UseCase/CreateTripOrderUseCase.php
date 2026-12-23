<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\Domain\Enum\TripOrderStatus;
use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\DTO\CreateTripOrderCommand;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\DuplicateInviteCodeException;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Inbound\CreateTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class CreateTripOrderUseCase implements CreateTripOrderUseCaseInterface
{
    public function __construct(
        private TourRepositoryInterface $tourRepository,
        private TripOrderRepositoryInterface $tripOrderRepository,
    ) {
    }

    public function execute(CreateTripOrderCommand $command): TripOrderResponse
    {
        $tour = $this->tourRepository->findById($command->tourId);
        if ($tour === null) {
            throw TourNotFoundException::withId($command->tourId);
        }

        $inviteCode = $this->resolveInviteCode($command->inviteCode);

        $tripOrder = new TripOrder(
            id: null,
            tourId: $command->tourId,
            inviteCode: $inviteCode,
            status: TripOrderStatus::COLLECTING_APPROVALS,
        );

        $savedOrder = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($savedOrder);
    }

    private function resolveInviteCode(?string $requestedCode): string
    {
        if ($requestedCode !== null && trim($requestedCode) !== '') {
            $normalized = strtoupper(trim($requestedCode));
            if ($this->tripOrderRepository->findByInviteCode($normalized) !== null) {
                throw DuplicateInviteCodeException::withCode($normalized);
            }

            return $normalized;
        }

        do {
            $generated = 'TRIP-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->tripOrderRepository->findByInviteCode($generated) !== null);

        return $generated;
    }
}
