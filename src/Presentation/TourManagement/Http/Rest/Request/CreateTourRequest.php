<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateTourRequest
{
    /**
     * @param list<GeoPointRequest> $routePolyline
     * @param list<CreatePickupPointRequest> $pickupPoints
     * @param list<string> $includedServices
     * @param list<string> $galleryUrls
     * @param list<CreateIncludedServiceRequest> $includedServiceItems
     * @param list<CreateTourDayRequest> $days
     * @param list<CreatePackingItemRequest> $packingItems
     * @param list<CreateExtraOptionRequest> $extraOptions
     */
    public function __construct(
        #[Assert\Positive]
        public int $operatorId,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $title,
        public ?string $description = null,
        #[Assert\GreaterThanOrEqual(0)]
        public float $basePrice = 0.0,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $startCity = '',
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $endCity = '',
        #[Assert\Valid]
        public array $routePolyline = [],
        #[Assert\Valid]
        public array $pickupPoints = [],
        public array $includedServices = [],
        public bool $enRoutePickup = false,
        #[Assert\GreaterThanOrEqual(0)]
        public int $availableSeats = 0,
        public bool $onlinePayment = false,
        #[Assert\Length(max: 2048)]
        public ?string $imageUrl = null,
        #[Assert\Length(max: 500)]
        public ?string $shortDescription = null,
        #[Assert\Count(max: 10)]
        public array $galleryUrls = [],
        #[Assert\Choice(choices: ['instant', 'scheduled', 'request'])]
        public string $bookingMechanics = 'instant',
        #[Assert\Choice(choices: ['NIGHTLY', 'TIMESLOT', 'OPEN_TICKET', 'REQUEST'])]
        public string $offerType = 'OPEN_TICKET',
        #[Assert\GreaterThanOrEqual(0)]
        public int $bookedParticipants = 0,
        #[Assert\Positive]
        public int $minParticipants = 1,
        #[Assert\Choice(choices: ['confirmed', 'collecting'])]
        public string $tourStatus = 'collecting',
        #[Assert\Length(max: 255)]
        public ?string $durationText = null,
        public ?string $terms = null,
        public ?string $weatherNotice = null,
        #[Assert\Range(min: 0, max: 5)]
        public float $rating = 0.0,
        #[Assert\GreaterThanOrEqual(0)]
        public int $reviewsCount = 0,
        #[Assert\Valid]
        public array $includedServiceItems = [],
        #[Assert\Valid]
        public array $days = [],
        #[Assert\Valid]
        public array $packingItems = [],
        #[Assert\Valid]
        public array $extraOptions = [],
    ) {
    }
}
