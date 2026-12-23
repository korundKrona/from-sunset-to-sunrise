<?php

declare(strict_types=1);

namespace App\Presentation\Common\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class GeoPointRequest
{
    public function __construct(
        #[Assert\Range(min: -90, max: 90)]
        public float $lat,
        #[Assert\Range(min: -180, max: 180)]
        public float $lng,
    ) {
    }
}
