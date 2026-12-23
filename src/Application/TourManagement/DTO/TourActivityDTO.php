<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TourActivity;

final readonly class TourActivityDTO
{
    public function __construct(
        public string $startTime,
        public ?string $endTime,
        public string $type,
        public string $title,
        public ?string $location = null,
        public ?string $description = null,
        public string $paymentStatus = 'included',
        public float $price = 0.0,
    ) {
    }

    public static function from(TourActivity $activity): self
    {
        return new self(
            startTime: $activity->getStartTime(),
            endTime: $activity->getEndTime(),
            type: $activity->getType(),
            title: $activity->getTitle(),
            location: $activity->getLocation(),
            description: $activity->getDescription(),
            paymentStatus: $activity->getPaymentStatus(),
            price: $activity->getPrice(),
        );
    }
}
