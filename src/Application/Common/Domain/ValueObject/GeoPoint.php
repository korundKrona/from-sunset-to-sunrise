<?php

declare(strict_types=1);

namespace App\Application\Common\Domain\ValueObject;

use App\Application\TourManagement\Exception\InvalidTourDataException;

final readonly class GeoPoint
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
        if ($lat < -90.0 || $lat > 90.0) {
            throw new InvalidTourDataException('Latitude must be between -90 and 90 degrees.');
        }

        if ($lng < -180.0 || $lng > 180.0) {
            throw new InvalidTourDataException('Longitude must be between -180 and 180 degrees.');
        }
    }
}
