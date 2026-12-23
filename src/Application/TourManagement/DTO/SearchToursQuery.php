<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class SearchToursQuery
{
    /**
     * @param list<string> $services
     */
    public function __construct(
        public ?string $city = null,
        public ?bool $enRoutePickup = null,
        public ?bool $onlinePayment = null,
        public array $services = [],
        public ?int $minSeats = null,
    ) {
    }
}
