<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Persistence\Doctrine\Repository;

use App\Application\Common\Domain\Model\Tour;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\Common\Port\Outbound\TourRepositoryInterface;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\PickupPointEntity;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\TourEntity;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\UserEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineTourRepository implements TourRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function save(Tour $tour): Tour
    {
        $operator = $this->entityManager->find(UserEntity::class, $tour->getOperatorId());
        if ($operator === null) {
            throw UserNotFoundException::withId($tour->getOperatorId());
        }

        $routePolyline = array_map(
            static fn (GeoPoint $point): array => ['lat' => $point->lat, 'lng' => $point->lng],
            $tour->getRoutePolyline(),
        );

        $entity = new TourEntity(
            operator: $operator,
            title: $tour->getTitle(),
            description: $tour->getDescription(),
            basePrice: $tour->getBasePrice(),
            startCity: $tour->getStartCity(),
            endCity: $tour->getEndCity(),
            routePolyline: $routePolyline,
            includedServices: $tour->getIncludedServices(),
            enRoutePickup: $tour->isEnRoutePickup(),
            availableSeats: $tour->getAvailableSeats(),
            onlinePayment: $tour->isOnlinePayment(),
            imageUrl: $tour->getImageUrl(),
        );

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

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity->toDomain();
    }
}
