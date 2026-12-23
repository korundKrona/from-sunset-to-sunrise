<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\DTO\CityResponse;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\Common\Domain\ValueObject\GeoPoint;

final readonly class TourItemResponse
{
    /**
     * @param list<string> $included_services
     * @param list<GeoPointDTO> $route_polyline
     */
    public function __construct(
        public string $id,
        public string $title,
        public ?string $description,
        public float $base_price,
        public CityResponse $start_city,
        public CityResponse $end_city,
        public array $included_services,
        public bool $en_route_pickup,
        public int $available_seats,
        public bool $online_payment,
        public ?string $image_url,
        public array $route_polyline = [],
        public string $booking_mechanics = 'scheduled',
        public int $booked_participants = 0,
        public int $min_participants = 1,
        public string $tour_status = 'collecting',
    ) {
    }

    public static function from(TourCatalogItemDTO $item): self
    {
        return new self(
            id: $item->id,
            title: $item->title,
            description: $item->description,
            base_price: $item->basePrice,
            start_city: CityResponse::from($item->startCity),
            end_city: CityResponse::from($item->endCity),
            included_services: $item->includedServices,
            en_route_pickup: $item->enRoutePickup,
            available_seats: $item->availableSeats,
            online_payment: $item->onlinePayment,
            image_url: $item->imageUrl,
            route_polyline: array_map(
                static fn (GeoPoint $point): GeoPointDTO => GeoPointDTO::from($point),
                $item->routePolyline,
            ),
            booking_mechanics: $item->bookingMechanics,
            booked_participants: $item->bookedParticipants,
            min_participants: $item->minParticipants,
            tour_status: $item->tourStatus,
        );
    }
}
