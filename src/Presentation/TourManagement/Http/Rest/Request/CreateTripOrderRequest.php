<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateTripOrderRequest
{
    public function __construct(
        #[Assert\Positive]
        public int $tourId,
        #[Assert\Positive]
        public int $userId,
        #[Assert\Positive]
        public ?int $pickupPointId = null,
        #[Assert\Length(max: 64)]
        public ?string $inviteCode = null,
    ) {
    }
}
