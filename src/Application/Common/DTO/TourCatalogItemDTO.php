<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class TourCatalogItemDTO
{
    /**
     * @param list<string> $includedServices
     */
    public function __construct(
        public string $id,
        public string $title,
        public ?string $description,
        public float $basePrice,
        public string $startCity,
        public string $endCity,
        public array $includedServices,
        public bool $enRoutePickup,
        public int $availableSeats,
        public bool $onlinePayment,
        public ?string $imageUrl,
    ) {
    }
}
