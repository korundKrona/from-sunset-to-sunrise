<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ApproveTripOrderRequest
{
    public function __construct(
        #[Assert\Positive]
        public int $participantId,
        #[Assert\Positive]
        public ?int $pickupPointId = null,
        #[Assert\Length(max: 255)]
        public ?string $customPickupCity = null,
        #[Assert\Range(min: -90, max: 90)]
        public ?float $lat = null,
        #[Assert\Range(min: -180, max: 180)]
        public ?float $lng = null,
    ) {
    }
}
