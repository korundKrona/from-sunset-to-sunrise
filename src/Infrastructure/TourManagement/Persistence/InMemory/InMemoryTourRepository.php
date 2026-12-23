<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\InMemory;

use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;

final class InMemoryTourRepository implements TourRepositoryInterface
{
    private int $nextTourId = 1;
    private int $nextPickupPointId = 1;

    /** @var array<int, Tour> */
    private array $tours = [];

    public function findById(int $id): ?Tour
    {
        return $this->tours[$id] ?? null;
    }

    public function addPickupPoint(int $tourId, PickupPoint $pickupPoint): PickupPoint
    {
        return new PickupPoint(
            id: $pickupPoint->getId() ?? $this->nextPickupPointId++,
            cityName: $pickupPoint->getCityName(),
            coordinates: $pickupPoint->getCoordinates(),
            priceModifier: $pickupPoint->getPriceModifier(),
            addedMinutes: $pickupPoint->getAddedMinutes(),
        );
    }

    public function save(Tour $tour): Tour
    {
        $tourId = $tour->getId() ?? $this->nextTourId++;

        $pickupPoints = array_map(
            fn (PickupPoint $point): PickupPoint => new PickupPoint(
                id: $point->getId() ?? $this->nextPickupPointId++,
                cityName: $point->getCityName(),
                coordinates: $point->getCoordinates(),
                priceModifier: $point->getPriceModifier(),
                addedMinutes: $point->getAddedMinutes(),
            ),
            $tour->getPickupPoints(),
        );

        $savedTour = new Tour(
            id: $tourId,
            operatorId: $tour->getOperatorId(),
            title: $tour->getTitle(),
            description: $tour->getDescription(),
            basePrice: $tour->getBasePrice(),
            startCity: $tour->getStartCity(),
            endCity: $tour->getEndCity(),
            routePolyline: $tour->getRoutePolyline(),
            pickupPoints: $pickupPoints,
        );

        $this->tours[$tourId] = $savedTour;

        return $savedTour;
    }
}
