<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

use App\Application\Common\Domain\ValueObject\GeoPoint;

final readonly class GeoPointDTO
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }

    public static function from(GeoPoint $point): self
    {
        return new self($point->lat, $point->lng);
    }
}
