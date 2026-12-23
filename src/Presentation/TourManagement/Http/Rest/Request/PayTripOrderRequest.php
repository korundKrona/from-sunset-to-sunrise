<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class PayTripOrderRequest
{
    public function __construct(
        #[Assert\Choice(choices: ['full', 'split'])]
        public string $mode = 'full',
        #[Assert\Positive]
        public ?int $participantId = null,
    ) {
    }
}
