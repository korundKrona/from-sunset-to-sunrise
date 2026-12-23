<?php

declare(strict_types=1);

namespace App\Application\Common\UseCase;

use App\Application\Common\DTO\CreatePickupPointDTO;
use App\Application\Common\DTO\CreateTourCommand;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\Common\DTO\PickupPointResponseDTO;
use App\Application\Common\DTO\TourResponseDTO;
use App\Application\Common\Domain\Model\PickupPoint;
use App\Application\Common\Domain\Model\Tour;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\Exception\TourCreationForbiddenException;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Inbound\CreateTourUseCaseInterface;
use App\Application\Common\Port\Outbound\TourRepositoryInterface;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;

final readonly class CreateTourUseCase implements CreateTourUseCaseInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private TourRepositoryInterface $tourRepository,
    ) {
    }

    public function execute(CreateTourCommand $command): TourResponseDTO
    {
        $operator = $this->userRepository->findById($command->operatorId);
        if ($operator === null) {
            throw UserNotFoundException::withId($command->operatorId);
        }

        if (!$operator->isTourOperator()) {
            throw TourCreationForbiddenException::notTourOperator($command->operatorId);
        }

        $routePolyline = array_map(
            static fn (GeoPointDTO $point): GeoPoint => new GeoPoint($point->lat, $point->lng),
            $command->routePolyline,
        );

        $pickupPoints = array_map(
            static fn (CreatePickupPointDTO $point): PickupPoint => new PickupPoint(
                id: null,
                cityName: $point->cityName,
                coordinates: new GeoPoint($point->lat, $point->lng),
                priceModifier: $point->priceModifier,
                addedMinutes: $point->addedMinutes,
            ),
            $command->pickupPoints,
        );

        $tour = new Tour(
            id: null,
            operatorId: $command->operatorId,
            title: $command->title,
            description: $command->description,
            basePrice: $command->basePrice,
            startCity: $command->startCity,
            endCity: $command->endCity,
            routePolyline: $routePolyline,
            pickupPoints: $pickupPoints,
        );

        $savedTour = $this->tourRepository->save($tour);

        return $this->mapToResponse($savedTour);
    }

    private function mapToResponse(Tour $tour): TourResponseDTO
    {
        $routePolyline = array_map(
            static fn (GeoPoint $point): GeoPointDTO => new GeoPointDTO($point->lat, $point->lng),
            $tour->getRoutePolyline(),
        );

        $pickupPoints = array_map(
            static fn (PickupPoint $point): PickupPointResponseDTO => new PickupPointResponseDTO(
                id: $point->getId(),
                cityName: $point->getCityName(),
                lat: $point->getCoordinates()->lat,
                lng: $point->getCoordinates()->lng,
                priceModifier: $point->getPriceModifier(),
                addedMinutes: $point->getAddedMinutes(),
            ),
            $tour->getPickupPoints(),
        );

        return new TourResponseDTO(
            id: $tour->getId(),
            operatorId: $tour->getOperatorId(),
            title: $tour->getTitle(),
            description: $tour->getDescription(),
            basePrice: $tour->getBasePrice(),
            startCity: $tour->getStartCity(),
            endCity: $tour->getEndCity(),
            routePolyline: $routePolyline,
            pickupPoints: $pickupPoints,
        );
    }
}
