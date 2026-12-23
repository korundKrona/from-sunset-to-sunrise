<?php

declare(strict_types=1);

namespace App\Application\Common\Domain\Model;

use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\Exception\InvalidTourDataException;

final class Tour
{
    /**
     * @param list<GeoPoint> $routePolyline
     * @param list<PickupPoint> $pickupPoints
     */
    public function __construct(
        private ?int $id,
        private int $operatorId,
        private string $title,
        private ?string $description,
        private float $basePrice,
        private string $startCity,
        private string $endCity,
        private array $routePolyline = [],
        private array $pickupPoints = [],
    ) {
        if (trim($title) === '') {
            throw new InvalidTourDataException('Tour title cannot be empty.');
        }

        if ($basePrice < 0.0) {
            throw new InvalidTourDataException('Tour base price cannot be negative.');
        }

        if (trim($startCity) === '' || trim($endCity) === '') {
            throw new InvalidTourDataException('Tour start and end cities cannot be empty.');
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

    public function getStartCity(): string
    {
        return $this->startCity;
    }

    public function getEndCity(): string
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
}
