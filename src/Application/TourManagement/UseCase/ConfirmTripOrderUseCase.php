<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\TourCreationForbiddenException;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\TourManagement\Port\Inbound\ConfirmTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class ConfirmTripOrderUseCase implements ConfirmTripOrderUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function execute(string $inviteCode, int $operatorId): TripOrderResponse
    {
        $operator = $this->userRepository->findById($operatorId);
        if ($operator === null) {
            throw UserNotFoundException::withId($operatorId);
        }

        if (!$operator->isTourOperator()) {
            throw TourCreationForbiddenException::notTourOperator($operatorId);
        }

        $tripOrder = $this->tripOrderRepository->findByInviteCode(strtoupper(trim($inviteCode)));
        if ($tripOrder === null) {
            throw TripOrderNotFoundException::withInviteCode($inviteCode);
        }

        $tripOrder->confirmByOperator(new \DateTimeImmutable('+30 minutes'));
        $saved = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($saved);
    }
}
