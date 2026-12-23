<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class TourDay
{
    /**
     * @param list<TourActivity> $activities
     */
    public function __construct(
        private ?int $id,
        private int $dayNumber,
        private string $title,
        private ?string $departureTime = null,
        private ?string $arrivalLocation = null,
        private ?string $arrivalTime = null,
        private string $cityPickupStatus = 'included',
        private float $cityPickupPrice = 0.0,
        private array $activities = [],
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDayNumber(): int
    {
        return $this->dayNumber;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDepartureTime(): ?string
    {
        return $this->departureTime;
    }

    public function getArrivalLocation(): ?string
    {
        return $this->arrivalLocation;
    }

    public function getArrivalTime(): ?string
    {
        return $this->arrivalTime;
    }

    public function getCityPickupStatus(): string
    {
        return $this->cityPickupStatus;
    }

    public function getCityPickupPrice(): float
    {
        return $this->cityPickupPrice;
    }

    /**
     * @return list<TourActivity>
     */
    public function getActivities(): array
    {
        return $this->activities;
    }
}
