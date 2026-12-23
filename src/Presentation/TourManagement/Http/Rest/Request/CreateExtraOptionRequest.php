<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateExtraOptionRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 64)]
        public string $code,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $title,
        #[Assert\GreaterThanOrEqual(0)]
        public float $price = 0.0,
    ) {
    }
}
