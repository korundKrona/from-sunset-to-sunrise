<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\Common\DTO\CityResponse;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Domain\Model\IncludedService;
use App\Application\TourManagement\Domain\Model\PackingItem;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\Domain\Model\TourDay;

final readonly class TourResponseDTO
{
    /**
     * @param list<GeoPointDTO> $routePolyline
     * @param list<PickupPointResponseDTO> $pickupPoints
     * @param list<IncludedServiceDTO> $includedServices
     * @param list<string> $galleryUrls
     * @param list<TourDayDTO> $days
     * @param list<PackingItemDTO> $packingItems
     * @param list<TourExtraOptionDTO> $extraOptions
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
        public array $days = [],
        public array $packingItems = [],
        public array $extraOptions = [],
    ) {
    }

    public static function from(Tour $tour): self
    {
        $includedServiceItems = $tour->getIncludedServiceItems();
        $includedServices = $includedServiceItems !== []
            ? array_map(
                static fn (IncludedService $service): IncludedServiceDTO => IncludedServiceDTO::from($service),
                $includedServiceItems,
            )
            : array_map(
                static fn (string $code): IncludedServiceDTO => new IncludedServiceDTO($code, $code),
                $tour->getIncludedServices(),
            );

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
            includedServices: $includedServices,
            enRoutePickup: $tour->isEnRoutePickup(),
            availableSeats: $tour->getAvailableSeats(),
            onlinePayment: $tour->isOnlinePayment(),
            imageUrl: $tour->getImageUrl(),
            shortDescription: $tour->getShortDescription(),
            galleryUrls: $tour->getGalleryUrls(),
            bookingMechanics: $tour->getBookingMechanics(),
            offerType: $tour->getOfferType(),
            bookedParticipants: $tour->getBookedParticipants(),
            minParticipants: $tour->getMinParticipants(),
            tourStatus: $tour->getTourStatus(),
            durationText: $tour->getDurationText(),
            terms: $tour->getTerms(),
            weatherNotice: $tour->getWeatherNotice(),
            rating: $tour->getRating(),
            reviewsCount: $tour->getReviewsCount(),
            days: array_map(
                static fn (TourDay $day): TourDayDTO => TourDayDTO::from($day),
                $tour->getDays(),
            ),
            packingItems: array_map(
                static fn (PackingItem $item): PackingItemDTO => PackingItemDTO::from($item),
                $tour->getPackingItems(),
            ),
            extraOptions: array_map(
                static fn (array $opt): TourExtraOptionDTO => new TourExtraOptionDTO(
                    code: $opt['code'],
                    title: $opt['title'],
                    price: (float) $opt['price'],
                ),
                $tour->getExtraOptions(),
            ),
        );
    }
}
