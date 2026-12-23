<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class CreatePickupPointDTO
{
    public function __construct(
        public string $cityName,
        public float $lat,
        public float $lng,
        public float $priceModifier = 0.0,
        public int $addedMinutes = 0,
    ) {
    }
}
