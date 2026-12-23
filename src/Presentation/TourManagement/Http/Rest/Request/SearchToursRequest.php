<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class SearchToursRequest
{
    public function __construct(
        public ?string $city = null,
        public ?bool $en_route_pickup = null,
        public ?bool $online_payment = null,
        public ?string $services = null,
        #[Assert\PositiveOrZero]
        public ?int $min_seats = null,
    ) {
    }
}
