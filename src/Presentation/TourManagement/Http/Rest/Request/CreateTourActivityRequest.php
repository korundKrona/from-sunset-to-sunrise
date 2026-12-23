<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateTourActivityRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 16)]
        public string $startTime,
        #[Assert\Length(max: 16)]
        public ?string $endTime = null,
        #[Assert\NotBlank]
        #[Assert\Choice(choices: ['activity', 'transfer', 'lunch', 'free_time'])]
        public string $type = 'activity',
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $title = '',
        #[Assert\Length(max: 255)]
        public ?string $location = null,
        public ?string $description = null,
        #[Assert\Choice(choices: ['included', 'surcharge', 'self_paid'])]
        public string $paymentStatus = 'included',
        #[Assert\GreaterThanOrEqual(0)]
        public float $price = 0.0,
    ) {
    }
}
