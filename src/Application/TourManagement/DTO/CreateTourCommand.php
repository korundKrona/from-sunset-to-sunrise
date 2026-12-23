<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\DTO\GeoPointDTO;

final readonly class CreateTourCommand
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<CreatePickupPointDTO> $pickupPoints
     * @param list<string> $includedServices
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
        public array $includedServices = [],
        public bool $enRoutePickup = false,
        public int $availableSeats = 0,
        public bool $onlinePayment = false,
        public ?string $imageUrl = null,
    ) {
    }
}
