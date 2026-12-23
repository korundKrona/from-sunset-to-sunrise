<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\InvalidTourDataException;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\TourManagement\Port\Inbound\ApproveTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class ApproveTripOrderUseCase implements ApproveTripOrderUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
        private TourRepositoryInterface $tourRepository,
    ) {
    }

    public function execute(
        string $inviteCode,
        int $participantId,
        ?int $pickupPointId = null,
        ?string $customPickupCity = null,
        ?float $lat = null,
        ?float $lng = null,
    ): TripOrderResponse {
        $tripOrder = $this->tripOrderRepository->findByInviteCode(strtoupper(trim($inviteCode)));
        if ($tripOrder === null) {
            throw TripOrderNotFoundException::withInviteCode($inviteCode);
        }

        $tour = $this->tourRepository->findById($tripOrder->getTourId());
        if ($tour === null) {
            throw TourNotFoundException::withId($tripOrder->getTourId());
        }

        $resolvedPickupPointId = $pickupPointId;
        $priceModifier = 0.0;

        if ($resolvedPickupPointId === null && $customPickupCity !== null && trim($customPickupCity) !== '') {
            $newPoint = $this->tourRepository->addPickupPoint(
                $tripOrder->getTourId(),
                new PickupPoint(
                    id: null,
                    cityName: trim($customPickupCity),
                    coordinates: new GeoPoint($lat ?? 54.7586, $lng ?? 83.1069),
                    priceModifier: 0.0,
                    addedMinutes: 15,
                ),
            );
            $resolvedPickupPointId = (int) $newPoint->getId();
        } elseif ($resolvedPickupPointId !== null) {
            $found = false;
            foreach ($tour->getPickupPoints() as $point) {
                if ($point->getId() === $resolvedPickupPointId) {
                    $priceModifier = $point->getPriceModifier();
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                throw new InvalidTourDataException(sprintf('Pickup point %d does not belong to tour %d.', $resolvedPickupPointId, (int) $tour->getId()));
            }
        }

        if ($resolvedPickupPointId === null) {
            throw new InvalidTourDataException('Either pickupPointId or customPickupCity must be provided.');
        }

        $participantCount = max(1, count($tripOrder->getParticipants()));
        $baseShare = round($tripOrder->getTotalPrice() / $participantCount, 2);

        foreach ($tripOrder->getParticipants() as $participant) {
            if ($participant->getId() === $participantId) {
                $participant->approve($resolvedPickupPointId, max(0.0, $baseShare + $priceModifier));
            }
        }

        $savedOrder = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($savedOrder);
    }
}
