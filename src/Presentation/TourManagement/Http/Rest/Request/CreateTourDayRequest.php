<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateTourDayRequest
{
    /**
     * @param list<CreateTourActivityRequest> $activities
     */
    public function __construct(
        #[Assert\Positive]
        public int $dayNumber,
        #[Assert\NotBlank]
        #[Assert\Length(max: 255)]
        public string $title,
        #[Assert\Length(max: 16)]
        public ?string $departureTime = null,
        #[Assert\Length(max: 255)]
        public ?string $arrivalLocation = null,
        #[Assert\Length(max: 16)]
        public ?string $arrivalTime = null,
        #[Assert\Choice(choices: ['included', 'surcharge', 'unavailable'])]
        public string $cityPickupStatus = 'included',
        #[Assert\GreaterThanOrEqual(0)]
        public float $cityPickupPrice = 0.0,
        #[Assert\Valid]
        public array $activities = [],
    ) {
    }
}
