<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class TourExtraOptionDTO
{
    public function __construct(
        public string $code,
        public string $title,
        public float $price = 0.0,
    ) {
    }
}
