<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\Domain\Enum\TripOrderStatus;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\Domain\Model\TripOrderParticipant;
use App\Application\TourManagement\DTO\CreateTripOrderCommand;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\DuplicateInviteCodeException;
use App\Application\TourManagement\Exception\InvalidTourDataException;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Inbound\CreateTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class CreateTripOrderUseCase implements CreateTripOrderUseCaseInterface
{
    public function __construct(
        private TourRepositoryInterface $tourRepository,
        private UserRepositoryInterface $userRepository,
        private TripOrderRepositoryInterface $tripOrderRepository,
    ) {
    }

    public function execute(CreateTripOrderCommand $command): TripOrderResponse
    {
        $tour = $this->tourRepository->findById($command->tourId);
        if ($tour === null) {
            throw TourNotFoundException::withId($command->tourId);
        }

        $user = $this->userRepository->findById($command->userId);
        if ($user === null) {
            throw UserNotFoundException::withId($command->userId);
        }

        $finalPrice = $this->resolveOrganizerPrice($tour, $command->pickupPointId);
        $inviteCode = $this->resolveInviteCode($command->inviteCode);

        $organizer = new TripOrderParticipant(
            id: null,
            name: $user->getName(),
            pickupPointId: $command->pickupPointId,
            isApproved: true,
            isPaid: false,
            finalPrice: $finalPrice,
        );

        $tripOrder = new TripOrder(
            id: null,
            tourId: $command->tourId,
            inviteCode: $inviteCode,
            status: TripOrderStatus::COLLECTING_APPROVALS,
            participants: [$organizer],
        );

        $savedOrder = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($savedOrder);
    }

    private function resolveOrganizerPrice(Tour $tour, ?int $pickupPointId): float
    {
        if ($pickupPointId === null) {
            return $tour->getBasePrice();
        }

        foreach ($tour->getPickupPoints() as $pickupPoint) {
            if ($pickupPoint->getId() === $pickupPointId) {
                return max(0.0, $tour->getBasePrice() + $pickupPoint->getPriceModifier());
            }
        }

        throw new InvalidTourDataException(sprintf(
            'Pickup point with ID %d does not belong to tour %d.',
            $pickupPointId,
            (int) $tour->getId(),
        ));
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
