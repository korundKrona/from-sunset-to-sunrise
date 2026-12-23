<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\CreatePickupPointDTO;
use App\Application\TourManagement\DTO\CreateTourCommand;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\Common\Domain\Model\City;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Exception\TourCreationForbiddenException;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\TourManagement\Port\Inbound\CreateTourUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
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
            startCity: new City(null, $command->startCity),
            endCity: new City(null, $command->endCity),
            routePolyline: $routePolyline,
            pickupPoints: $pickupPoints,
            includedServices: $command->includedServices,
            enRoutePickup: $command->enRoutePickup,
            availableSeats: $command->availableSeats,
            onlinePayment: $command->onlinePayment,
            imageUrl: $command->imageUrl,
        );

        $savedTour = $this->tourRepository->save($tour);

        return TourResponseDTO::from($savedTour);
    }
}
