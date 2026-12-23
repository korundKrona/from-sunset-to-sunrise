<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Repository;

use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\CityEntity;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\UserEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\PickupPointEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourActivityEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourDayEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourIncludedServiceEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourPackingItemEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineTourRepository implements TourRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findById(int $id): ?Tour
    {
        $entity = $this->entityManager->find(TourEntity::class, $id);

        return $entity?->toDomain();
    }

    public function addPickupPoint(int $tourId, PickupPoint $pickupPoint): PickupPoint
    {
        $tourEntity = $this->entityManager->find(TourEntity::class, $tourId);
        if ($tourEntity === null) {
            throw TourNotFoundException::withId($tourId);
        }

        $pointEntity = new PickupPointEntity(
            tour: $tourEntity,
            cityName: $pickupPoint->getCityName(),
            lat: $pickupPoint->getCoordinates()->lat,
            lng: $pickupPoint->getCoordinates()->lng,
            priceModifier: $pickupPoint->getPriceModifier(),
            addedMinutes: $pickupPoint->getAddedMinutes(),
        );

        $tourEntity->addPickupPoint($pointEntity);
        $tourEntity->appendRoutePoint($pickupPoint->getCoordinates()->lat, $pickupPoint->getCoordinates()->lng);
        $this->entityManager->persist($pointEntity);
        $this->entityManager->flush();

        return $pointEntity->toDomain();
    }

    public function save(Tour $tour): Tour
    {
        $operator = $this->entityManager->find(UserEntity::class, $tour->getOperatorId());
        if ($operator === null) {
            throw UserNotFoundException::withId($tour->getOperatorId());
        }

        $startCity = $this->entityManager->getRepository(CityEntity::class)->findOneBy([
            'name' => $tour->getStartCity()->getName(),
        ]);
        if ($startCity === null) {
            $startCity = new CityEntity($tour->getStartCity()->getName());
            $this->entityManager->persist($startCity);
        }

        $routePolyline = array_map(
            static fn (GeoPoint $point): array => ['lat' => $point->lat, 'lng' => $point->lng],
            $tour->getRoutePolyline(),
        );

        $entity = $tour->getId() !== null
            ? $this->entityManager->find(TourEntity::class, $tour->getId())
            : null;

        if ($entity !== null) {
            $entity->updateDetails(
                operator: $operator,
                title: $tour->getTitle(),
                description: $tour->getDescription(),
                basePrice: $tour->getBasePrice(),
                startCity: $startCity,
                endCity: $tour->getEndCity()->getName(),
                routePolyline: $routePolyline,
                includedServices: $tour->getIncludedServices(),
                enRoutePickup: $tour->isEnRoutePickup(),
                availableSeats: $tour->getAvailableSeats(),
                onlinePayment: $tour->isOnlinePayment(),
                imageUrl: $tour->getImageUrl(),
                shortDescription: $tour->getShortDescription(),
                galleryUrls: $tour->getGalleryUrls(),
                bookingMechanics: $tour->getBookingMechanics(),
                offerType: $tour->getOfferType(),
                bookedParticipants: $tour->getBookedParticipants(),
                minParticipants: $tour->getMinParticipants(),
                tourStatus: $tour->getTourStatus(),
                durationText: $tour->getDurationText(),
                terms: $tour->getTerms(),
                weatherNotice: $tour->getWeatherNotice(),
                rating: $tour->getRating(),
                reviewsCount: $tour->getReviewsCount(),
                extraOptions: $tour->getExtraOptions(),
            );
            $this->entityManager->flush();
        } else {
            $entity = new TourEntity(
                operator: $operator,
                title: $tour->getTitle(),
                description: $tour->getDescription(),
                basePrice: $tour->getBasePrice(),
                startCity: $startCity,
                endCity: $tour->getEndCity()->getName(),
                routePolyline: $routePolyline,
                includedServices: $tour->getIncludedServices(),
                enRoutePickup: $tour->isEnRoutePickup(),
                availableSeats: $tour->getAvailableSeats(),
                onlinePayment: $tour->isOnlinePayment(),
                imageUrl: $tour->getImageUrl(),
                shortDescription: $tour->getShortDescription(),
                galleryUrls: $tour->getGalleryUrls(),
                bookingMechanics: $tour->getBookingMechanics(),
                offerType: $tour->getOfferType(),
                bookedParticipants: $tour->getBookedParticipants(),
                minParticipants: $tour->getMinParticipants(),
                tourStatus: $tour->getTourStatus(),
                durationText: $tour->getDurationText(),
                terms: $tour->getTerms(),
                weatherNotice: $tour->getWeatherNotice(),
                rating: $tour->getRating(),
                reviewsCount: $tour->getReviewsCount(),
                extraOptions: $tour->getExtraOptions(),
            );
            $this->entityManager->persist($entity);
        }

        foreach ($tour->getPickupPoints() as $pickupPoint) {
            $entity->addPickupPoint(new PickupPointEntity(
                tour: $entity,
                cityName: $pickupPoint->getCityName(),
                lat: $pickupPoint->getCoordinates()->lat,
                lng: $pickupPoint->getCoordinates()->lng,
                priceModifier: $pickupPoint->getPriceModifier(),
                addedMinutes: $pickupPoint->getAddedMinutes(),
            ));
        }

        foreach ($tour->getIncludedServiceItems() as $service) {
            $entity->addIncludedServiceEntity(new TourIncludedServiceEntity(
                tour: $entity,
                code: $service->getCode(),
                title: $service->getTitle(),
                description: $service->getDescription(),
            ));
        }

        foreach ($tour->getDays() as $day) {
            $dayEntity = new TourDayEntity(
                tour: $entity,
                dayNumber: $day->getDayNumber(),
                title: $day->getTitle(),
                departureTime: $day->getDepartureTime(),
                arrivalLocation: $day->getArrivalLocation(),
                arrivalTime: $day->getArrivalTime(),
                cityPickupStatus: $day->getCityPickupStatus(),
                cityPickupPrice: $day->getCityPickupPrice(),
            );

            foreach ($day->getActivities() as $activity) {
                $dayEntity->addActivity(new TourActivityEntity(
                    tourDay: $dayEntity,
                    startTime: $activity->getStartTime(),
                    endTime: $activity->getEndTime(),
                    type: $activity->getType(),
                    title: $activity->getTitle(),
                    location: $activity->getLocation(),
                    description: $activity->getDescription(),
                    paymentStatus: $activity->getPaymentStatus(),
                    price: $activity->getPrice(),
                ));
            }

            $entity->addDay($dayEntity);
        }

        foreach ($tour->getPackingItems() as $item) {
            $entity->addPackingItem(new TourPackingItemEntity(
                tour: $entity,
                category: $item->getCategory(),
                title: $item->getTitle(),
                status: $item->getStatus(),
                seasonNote: $item->getSeasonNote(),
            ));
        }

        $this->entityManager->flush();

        return $entity->toDomain();
    }
}
