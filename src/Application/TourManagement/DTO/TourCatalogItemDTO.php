<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;

final readonly class TourCatalogItemDTO
{
    /**
     * @param list<string> $includedServices
     * @param list<GeoPoint> $routePolyline
     */
    public function __construct(
        public string $id,
        public string $title,
        public ?string $description,
        public float $basePrice,
        public City $startCity,
        public City $endCity,
        public array $includedServices,
        public bool $enRoutePickup,
        public int $availableSeats,
        public bool $onlinePayment,
        public ?string $imageUrl,
        public array $routePolyline = [],
        public string $bookingMechanics = 'scheduled',
        public int $bookedParticipants = 0,
        public int $minParticipants = 1,
        public string $tourStatus = 'collecting',
    ) {
    }
}
