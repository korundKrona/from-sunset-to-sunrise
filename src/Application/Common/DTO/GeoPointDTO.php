<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class GeoPointDTO
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }
}
