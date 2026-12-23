<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class CreateTourCommand
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<CreatePickupPointDTO> $pickupPoints
     */
    public function __construct(
        public int $operatorId,
        public string $title,
        public ?string $description,
        public float $basePrice,
        public string $startCity,
        public string $endCity,
        public array $routePolyline = [],
        public array $pickupPoints = [],
    ) {
    }
}
