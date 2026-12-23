<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Exception\InvalidTourDataException;

final class Tour
{
    /**
     * @param list<GeoPoint> $routePolyline
     * @param list<PickupPoint> $pickupPoints
     * @param list<string> $includedServices
     */
    public function __construct(
        private ?int $id,
        private int $operatorId,
        private string $title,
        private ?string $description,
        private float $basePrice,
        private City $startCity,
        private City $endCity,
        private array $routePolyline = [],
        private array $pickupPoints = [],
        private array $includedServices = [],
        private bool $enRoutePickup = false,
        private int $availableSeats = 0,
        private bool $onlinePayment = false,
        private ?string $imageUrl = null,
    ) {
        if (trim($title) === '') {
            throw new InvalidTourDataException('Tour title cannot be empty.');
        }

        if ($basePrice < 0.0) {
            throw new InvalidTourDataException('Tour base price cannot be negative.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOperatorId(): int
    {
        return $this->operatorId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function getStartCity(): City
    {
        return $this->startCity;
    }

    public function getEndCity(): City
    {
        return $this->endCity;
    }

    /**
     * @return list<GeoPoint>
     */
    public function getRoutePolyline(): array
    {
        return $this->routePolyline;
    }

    /**
     * @return list<PickupPoint>
     */
    public function getPickupPoints(): array
    {
        return $this->pickupPoints;
    }

    /**
     * @return list<string>
     */
    public function getIncludedServices(): array
    {
        return $this->includedServices;
    }

    public function isEnRoutePickup(): bool
    {
        return $this->enRoutePickup;
    }

    public function getAvailableSeats(): int
    {
        return $this->availableSeats;
    }

    public function isOnlinePayment(): bool
    {
        return $this->onlinePayment;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }
}
