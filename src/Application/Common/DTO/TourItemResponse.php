<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class TourItemResponse
{
    /**
     * @param list<string> $included_services
     */
    public function __construct(
        public string $id,
        public string $title,
        public ?string $description,
        public float $base_price,
        public string $start_city,
        public string $end_city,
        public array $included_services,
        public bool $en_route_pickup,
        public int $available_seats,
        public bool $online_payment,
        public ?string $image_url,
    ) {
    }

    public static function from(TourCatalogItemDTO $item): self
    {
        return new self(
            id: $item->id,
            title: $item->title,
            description: $item->description,
            base_price: $item->basePrice,
            start_city: $item->startCity,
            end_city: $item->endCity,
            included_services: $item->includedServices,
            en_route_pickup: $item->enRoutePickup,
            available_seats: $item->availableSeats,
            online_payment: $item->onlinePayment,
            image_url: $item->imageUrl,
        );
    }
}
