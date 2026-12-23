<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Exception\InvalidTourDataException;

final class PickupPoint
{
    public function __construct(
        private ?int $id,
        private string $cityName,
        private GeoPoint $coordinates,
        private float $priceModifier = 0.0,
        private int $addedMinutes = 0,
    ) {
        if (trim($cityName) === '') {
            throw new InvalidTourDataException('Pickup point city name cannot be empty.');
        }

        if ($addedMinutes < 0) {
            throw new InvalidTourDataException('Pickup point added minutes cannot be negative.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCityName(): string
    {
        return $this->cityName;
    }

    public function getCoordinates(): GeoPoint
    {
        return $this->coordinates;
    }

    public function getPriceModifier(): float
    {
        return $this->priceModifier;
    }

    public function getAddedMinutes(): int
    {
        return $this->addedMinutes;
    }
}
