<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\Domain\Enum\TripOrderStatus;
use App\Application\TourManagement\Domain\Model\PickupPoint;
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

        $organizerUser = $this->userRepository->findById($command->userId);
        if ($organizerUser === null) {
            throw UserNotFoundException::withId($command->userId);
        }

        $travelersCount = max(1, $command->travelersCount, count($command->participants));
        $totalPrice = $this->calculateTotalPrice($tour, $command, $travelersCount);
        $inviteCode = $this->resolveInviteCode($command->inviteCode);

        $resolvedPickupPointId = $command->pickupPointId;
        if ($resolvedPickupPointId === null && $command->customPickupCity !== null && trim($command->customPickupCity) !== '') {
            $newPoint = $this->tourRepository->addPickupPoint(
                $command->tourId,
                new PickupPoint(
                    id: null,
                    cityName: trim($command->customPickupCity),
                    coordinates: new GeoPoint(
                        $command->customPickupLat ?? 54.7586,
                        $command->customPickupLng ?? 83.1069,
                    ),
                    priceModifier: 0.0,
                    addedMinutes: 15,
                ),
            );
            $resolvedPickupPointId = $newPoint->getId();
            $tour = $this->tourRepository->findById($command->tourId) ?? $tour;
        }

        $participantInputs = $command->participants;
        $hasOrganizer = false;
        foreach ($participantInputs as $p) {
            if (($p['userId'] ?? null) === $command->userId) {
                $hasOrganizer = true;
                break;
            }
        }

        if (!$hasOrganizer) {
            array_unshift($participantInputs, [
                'userId' => $command->userId,
                'name' => $organizerUser->getName(),
                'pickupPointId' => $resolvedPickupPointId,
                'passportData' => null,
                'splitInvite' => false,
            ]);
        } elseif ($resolvedPickupPointId !== null) {
            foreach ($participantInputs as &$p) {
                if (($p['userId'] ?? null) === $command->userId && ($p['pickupPointId'] ?? null) === null) {
                    $p['pickupPointId'] = $resolvedPickupPointId;
                }
            }
            unset($p);
        }

        $participantCount = max(1, count($participantInputs));
        $baseShare = round($totalPrice / $participantCount, 2);

        $participants = [];
        foreach ($participantInputs as $input) {
            $pUserId = $input['userId'] ?? null;
            $pName = trim((string) ($input['name'] ?? ''));

            if ($pUserId !== null) {
                $registered = $this->userRepository->findById((int) $pUserId);
                if ($registered === null) {
                    throw UserNotFoundException::withId((int) $pUserId);
                }
                if ($pName === '') {
                    $pName = $registered->getName();
                }
            }

            if ($pName === '') {
                throw new InvalidTourDataException('Participant name cannot be empty.');
            }

            $pickupId = $input['pickupPointId'] ?? null;
            $modifier = $pickupId !== null ? $this->resolvePickupModifier($tour, (int) $pickupId) : 0.0;
            $inviteToken = !empty($input['splitInvite'])
                ? 'SPLIT-' . strtoupper(bin2hex(random_bytes(3)))
                : null;

            $participants[] = new TripOrderParticipant(
                id: null,
                name: $pName,
                pickupPointId: $pickupId !== null ? (int) $pickupId : null,
                isApproved: $pUserId === $command->userId,
                isPaid: false,
                finalPrice: max(0.0, $baseShare + $modifier),
                userId: $pUserId !== null ? (int) $pUserId : null,
                passportData: $input['passportData'] ?? null,
                inviteToken: $inviteToken,
            );
        }

        $tripOrder = new TripOrder(
            id: null,
            tourId: $command->tourId,
            inviteCode: $inviteCode,
            status: TripOrderStatus::AWAITING_PAYMENT,
            paymentDeadline: new \DateTimeImmutable('+30 minutes'),
            participants: $participants,
            travelersCount: $travelersCount,
            daysCount: max(1, $command->daysCount),
            departureDate: $command->departureDate,
            selectedOptions: $command->selectedOptions,
            transferOption: $command->transferOption,
            flightOption: $command->flightOption,
            accommodationOption: $command->accommodationOption,
            paymentMode: $command->paymentMode,
            totalPrice: $totalPrice,
            tickets: [],
        );

        $savedOrder = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($savedOrder);
    }

    private function calculateTotalPrice(Tour $tour, CreateTripOrderCommand $command, int $travelersCount): float
    {
        $total = $tour->getBasePrice() * $travelersCount;

        foreach ($command->selectedOptions as $option) {
            $total += max(0.0, (float) ($option['price'] ?? 0.0));
        }

        if (($command->transferOption['enabled'] ?? false) === true) {
            $total += max(0.0, (float) ($command->transferOption['price'] ?? 0.0));
        }

        if (($command->flightOption['enabled'] ?? false) === true) {
            $total += max(0.0, (float) ($command->flightOption['price'] ?? 0.0));
        }

        if (($command->accommodationOption['enabled'] ?? false) === true) {
            $total += max(0.0, (float) ($command->accommodationOption['price'] ?? 0.0));
        }

        return round($total, 2);
    }

    private function resolvePickupModifier(Tour $tour, int $pickupPointId): float
    {
        foreach ($tour->getPickupPoints() as $pickupPoint) {
            if ($pickupPoint->getId() === $pickupPointId) {
                return $pickupPoint->getPriceModifier();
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
