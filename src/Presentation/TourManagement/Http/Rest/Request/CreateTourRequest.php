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
    ) {
    }
}
