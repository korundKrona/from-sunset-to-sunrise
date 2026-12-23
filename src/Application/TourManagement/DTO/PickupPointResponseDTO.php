<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\PickupPoint;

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

    public static function from(PickupPoint $point): self
    {
        return new self(
            id: $point->getId(),
            cityName: $point->getCityName(),
            lat: $point->getCoordinates()->lat,
            lng: $point->getCoordinates()->lng,
            priceModifier: $point->getPriceModifier(),
            addedMinutes: $point->getAddedMinutes(),
        );
    }
}
