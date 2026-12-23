<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class JoinTripOrderRequest
{
    public function __construct(
        #[Assert\Length(max: 255)]
        public string $name = '',
        #[Assert\Positive]
        public ?int $userId = null,
        #[Assert\Positive]
        public ?int $pickupPointId = null,
        #[Assert\Length(max: 255)]
        public ?string $passportData = null,
    ) {
    }
}
