<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\Domain\Model\IncludedService;
use App\Application\TourManagement\Domain\Model\PackingItem;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\Domain\Model\TourActivity;
use App\Application\TourManagement\Domain\Model\TourDay;
use App\Application\TourManagement\DTO\CreatePickupPointDTO;
use App\Application\TourManagement\DTO\IncludedServiceDTO;
use App\Application\TourManagement\DTO\PackingItemDTO;
use App\Application\TourManagement\DTO\TourActivityDTO;
use App\Application\TourManagement\DTO\TourDayDTO;
use App\Application\TourManagement\DTO\TourExtraOptionDTO;
use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\TourManagement\DTO\UpdateTourCommand;
use App\Application\TourManagement\Exception\TourCreationForbiddenException;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Inbound\UpdateTourUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;

final readonly class UpdateTourUseCase implements UpdateTourUseCaseInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private TourRepositoryInterface $tourRepository,
    ) {
    }

    public function execute(UpdateTourCommand $command): TourResponseDTO
    {
        if ($this->tourRepository->findById($command->tourId) === null) {
            throw TourNotFoundException::withId($command->tourId);
        }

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

        $includedServiceItems = array_map(
            static fn (IncludedServiceDTO $service): IncludedService => new IncludedService(
                id: null,
                code: $service->code,
                title: $service->title,
                description: $service->description,
            ),
            $command->includedServiceItems,
        );

        $includedServiceCodes = $command->includedServices !== []
            ? $command->includedServices
            : array_values(array_map(
                static fn (IncludedService $service): string => $service->getCode(),
                $includedServiceItems,
            ));

        $days = array_map(
            static fn (TourDayDTO $day): TourDay => new TourDay(
                id: null,
                dayNumber: $day->dayNumber,
                title: $day->title,
                departureTime: $day->departureTime,
                arrivalLocation: $day->arrivalLocation,
                arrivalTime: $day->arrivalTime,
                cityPickupStatus: $day->cityPickupStatus,
                cityPickupPrice: $day->cityPickupPrice,
                activities: array_map(
                    static fn (TourActivityDTO $activity): TourActivity => new TourActivity(
                        id: null,
                        startTime: $activity->startTime,
                        endTime: $activity->endTime,
                        type: $activity->type,
                        title: $activity->title,
                        location: $activity->location,
                        description: $activity->description,
                        paymentStatus: $activity->paymentStatus,
                        price: $activity->price,
                    ),
                    $day->activities,
                ),
            ),
            $command->days,
        );

        $packingItems = array_map(
            static fn (PackingItemDTO $item): PackingItem => new PackingItem(
                id: null,
                category: $item->category,
                title: $item->title,
                status: $item->status,
                seasonNote: $item->seasonNote,
            ),
            $command->packingItems,
        );

        $tour = new Tour(
            id: $command->tourId,
            operatorId: $command->operatorId,
            title: $command->title,
            description: $command->description,
            basePrice: $command->basePrice,
            startCity: new City(null, $command->startCity),
            endCity: new City(null, $command->endCity),
            routePolyline: $routePolyline,
            pickupPoints: $pickupPoints,
            includedServices: $includedServiceCodes,
            enRoutePickup: $command->enRoutePickup,
            availableSeats: $command->availableSeats,
            onlinePayment: $command->onlinePayment,
            imageUrl: $command->imageUrl,
            shortDescription: $command->shortDescription,
            galleryUrls: $command->galleryUrls,
            bookingMechanics: $command->bookingMechanics,
            offerType: $command->offerType,
            bookedParticipants: $command->bookedParticipants,
            minParticipants: $command->minParticipants,
            tourStatus: $command->tourStatus,
            durationText: $command->durationText,
            terms: $command->terms,
            weatherNotice: $command->weatherNotice,
            rating: $command->rating,
            reviewsCount: $command->reviewsCount,
            includedServiceItems: $includedServiceItems,
            days: $days,
            packingItems: $packingItems,
            extraOptions: array_map(
                static fn (TourExtraOptionDTO $opt): array => [
                    'code' => $opt->code,
                    'title' => $opt->title,
                    'price' => $opt->price,
                ],
                $command->extraOptions,
            ),
        );

        $savedTour = $this->tourRepository->save($tour);

        return TourResponseDTO::from($savedTour);
    }
}
