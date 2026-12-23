<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\Domain\Model\TripOrderParticipant;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\InvalidTourDataException;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\TourManagement\Port\Inbound\JoinTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class JoinTripOrderUseCase implements JoinTripOrderUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function execute(
        string $inviteCode,
        string $name,
        ?int $userId = null,
        ?int $pickupPointId = null,
        ?string $passportData = null,
    ): TripOrderResponse {
        $tripOrder = $this->tripOrderRepository->findByInviteCode(strtoupper(trim($inviteCode)));
        if ($tripOrder === null) {
            throw TripOrderNotFoundException::withInviteCode($inviteCode);
        }

        $resolvedName = trim($name);
        if ($userId !== null) {
            $user = $this->userRepository->findById($userId);
            if ($user === null) {
                throw UserNotFoundException::withId($userId);
            }
            if ($resolvedName === '') {
                $resolvedName = $user->getName();
            }
        }

        if ($resolvedName === '') {
            throw new InvalidTourDataException('Participant name cannot be empty.');
        }

        $participant = new TripOrderParticipant(
            id: null,
            name: $resolvedName,
            pickupPointId: $pickupPointId,
            isApproved: true,
            isPaid: false,
            finalPrice: 0.0,
            userId: $userId,
            passportData: $passportData,
            inviteToken: 'LINK-' . strtoupper(bin2hex(random_bytes(3))),
        );

        $tripOrder->addParticipantAndRecalculateSplit($participant);
        $saved = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($saved);
    }
}
