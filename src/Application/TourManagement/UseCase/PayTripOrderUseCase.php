<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Exception\TripOrderNotFoundException;
use App\Application\TourManagement\Port\Inbound\PayTripOrderUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;

final readonly class PayTripOrderUseCase implements PayTripOrderUseCaseInterface
{
    public function __construct(
        private TripOrderRepositoryInterface $tripOrderRepository,
    ) {
    }

    public function execute(string $inviteCode, string $mode = 'full', ?int $participantId = null): TripOrderResponse
    {
        $tripOrder = $this->tripOrderRepository->findByInviteCode(strtoupper(trim($inviteCode)));
        if ($tripOrder === null) {
            throw TripOrderNotFoundException::withInviteCode($inviteCode);
        }

        $now = new \DateTimeImmutable();

        if ($mode === 'split' && $participantId !== null) {
            $tripOrder->payParticipant($participantId, $now);
        } else {
            $tripOrder->payFull($now);
        }

        $savedOrder = $this->tripOrderRepository->save($tripOrder);

        return TripOrderResponse::from($savedOrder);
    }
}
