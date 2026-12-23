<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreatePickupPointRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $cityName,
        #[Assert\Range(min: -90, max: 90)]
        public float $lat,
        #[Assert\Range(min: -180, max: 180)]
        public float $lng,
        public float $priceModifier = 0.0,
        #[Assert\GreaterThanOrEqual(0)]
        public int $addedMinutes = 0,
    ) {
    }
}
