<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\DTO\CityResponse;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\Common\Domain\ValueObject\GeoPoint;

final readonly class TourResponseDTO
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<PickupPointResponseDTO> $pickupPoints
     * @param list<string> $includedServices
     */
    public function __construct(
        public ?int $id,
        public int $operatorId,
        public string $title,
        public ?string $description,
        public float $basePrice,
        public CityResponse $startCity,
        public CityResponse $endCity,
        public array $routePolyline,
        public array $pickupPoints,
        public array $includedServices = [],
        public bool $enRoutePickup = false,
        public int $availableSeats = 0,
        public bool $onlinePayment = false,
        public ?string $imageUrl = null,
    ) {
    }

    public static function from(Tour $tour): self
    {
        return new self(
            id: $tour->getId(),
            operatorId: $tour->getOperatorId(),
            title: $tour->getTitle(),
            description: $tour->getDescription(),
            basePrice: $tour->getBasePrice(),
            startCity: CityResponse::from($tour->getStartCity()),
            endCity: CityResponse::from($tour->getEndCity()),
            routePolyline: array_map(
                static fn (GeoPoint $point): GeoPointDTO => GeoPointDTO::from($point),
                $tour->getRoutePolyline(),
            ),
            pickupPoints: array_map(
                static fn (PickupPoint $point): PickupPointResponseDTO => PickupPointResponseDTO::from($point),
                $tour->getPickupPoints(),
            ),
            includedServices: $tour->getIncludedServices(),
            enRoutePickup: $tour->isEnRoutePickup(),
            availableSeats: $tour->getAvailableSeats(),
            onlinePayment: $tour->isOnlinePayment(),
            imageUrl: $tour->getImageUrl(),
        );
    }
}
