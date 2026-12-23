<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TourActivity;
use App\Application\TourManagement\Domain\Model\TourDay;

final readonly class TourDayDTO
{
    /**
     * @param list<TourActivityDTO> $activities
     */
    public function __construct(
        public int $dayNumber,
        public string $title,
        public ?string $departureTime = null,
        public ?string $arrivalLocation = null,
        public ?string $arrivalTime = null,
        public string $cityPickupStatus = 'included',
        public float $cityPickupPrice = 0.0,
        public array $activities = [],
    ) {
    }

    public static function from(TourDay $day): self
    {
        return new self(
            dayNumber: $day->getDayNumber(),
            title: $day->getTitle(),
            departureTime: $day->getDepartureTime(),
            arrivalLocation: $day->getArrivalLocation(),
            arrivalTime: $day->getArrivalTime(),
            cityPickupStatus: $day->getCityPickupStatus(),
            cityPickupPrice: $day->getCityPickupPrice(),
            activities: array_map(
                static fn (TourActivity $activity): TourActivityDTO => TourActivityDTO::from($activity),
                $day->getActivities(),
            ),
        );
    }
}
