<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TripOrderParticipant;

final readonly class TripOrderParticipantResponse
{
    public function __construct(
        public ?int $id,
        public string $name,
        public ?int $pickup_point_id,
        public bool $is_approved,
        public bool $is_paid,
        public float $final_price,
    ) {
    }

    public static function from(TripOrderParticipant $participant): self
    {
        return new self(
            id: $participant->getId(),
            name: $participant->getName(),
            pickup_point_id: $participant->getPickupPointId(),
            is_approved: $participant->isApproved(),
            is_paid: $participant->isPaid(),
            final_price: $participant->getFinalPrice(),
        );
    }
}
