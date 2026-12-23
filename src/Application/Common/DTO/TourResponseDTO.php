<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class TourResponseDTO
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<PickupPointResponseDTO> $pickupPoints
     */
    public function __construct(
        public ?int $id,
        public int $operatorId,
        public string $title,
        public ?string $description,
        public float $basePrice,
        public string $startCity,
        public string $endCity,
        public array $routePolyline,
        public array $pickupPoints,
    ) {
    }
}
