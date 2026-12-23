<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\DTO\GeoPointDTO;

final readonly class UpdateTourCommand
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<CreatePickupPointDTO> $pickupPoints
     * @param list<string> $includedServices
     * @param list<string> $galleryUrls
     * @param list<IncludedServiceDTO> $includedServiceItems
     * @param list<TourDayDTO> $days
     * @param list<PackingItemDTO> $packingItems
     * @param list<TourExtraOptionDTO> $extraOptions
     */
    public function __construct(
        public int $tourId,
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
        public ?string $shortDescription = null,
        public array $galleryUrls = [],
        public string $bookingMechanics = 'instant',
        public string $offerType = 'OPEN_TICKET',
        public int $bookedParticipants = 0,
        public int $minParticipants = 1,
        public string $tourStatus = 'collecting',
        public ?string $durationText = null,
        public ?string $terms = null,
        public ?string $weatherNotice = null,
        public float $rating = 0.0,
        public int $reviewsCount = 0,
        public array $includedServiceItems = [],
        public array $days = [],
        public array $packingItems = [],
        public array $extraOptions = [],
    ) {
    }
}
