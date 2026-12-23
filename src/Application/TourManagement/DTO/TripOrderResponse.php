<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\Domain\Model\TripOrderParticipant;

final readonly class TripOrderResponse
{
    /**
     * @param list<TripOrderParticipantResponse> $participants
     */
    public function __construct(
        public ?int $id,
        public int $tour_id,
        public string $invite_code,
        public string $status,
        public ?string $payment_deadline,
        public array $participants,
    ) {
    }

    public static function from(TripOrder $tripOrder): self
    {
        return new self(
            id: $tripOrder->getId(),
            tour_id: $tripOrder->getTourId(),
            invite_code: $tripOrder->getInviteCode(),
            status: $tripOrder->getStatus()->value,
            payment_deadline: $tripOrder->getPaymentDeadline()?->format(\DateTimeInterface::ATOM),
            participants: array_map(
                static fn (TripOrderParticipant $participant): TripOrderParticipantResponse => TripOrderParticipantResponse::from($participant),
                $tripOrder->getParticipants(),
            ),
        );
    }
}
