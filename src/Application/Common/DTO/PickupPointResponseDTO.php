<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class PickupPointResponseDTO
{
    public function __construct(
        public ?int $id,
        public string $cityName,
        public float $lat,
        public float $lng,
        public float $priceModifier,
        public int $addedMinutes,
    ) {
    }
}
