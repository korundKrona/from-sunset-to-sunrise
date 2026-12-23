<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Repository;

use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\Exception\TourNotFoundException;
use App\Application\TourManagement\Port\Outbound\TripOrderRepositoryInterface;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\PickupPointEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TripOrderEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TripOrderParticipantEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineTripOrderRepository implements TripOrderRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findByInviteCode(string $inviteCode): ?TripOrder
    {
        $entity = $this->entityManager->getRepository(TripOrderEntity::class)->findOneBy([
            'inviteCode' => $inviteCode,
        ]);

        return $entity?->toDomain();
    }

    public function findAll(): array
    {
        /** @var list<TripOrderEntity> $entities */
        $entities = $this->entityManager->getRepository(TripOrderEntity::class)->findBy([], ['id' => 'DESC']);

        return array_map(
            static fn (TripOrderEntity $entity): TripOrder => $entity->toDomain(),
            $entities,
        );
    }

    public function save(TripOrder $tripOrder): TripOrder
    {
        if ($tripOrder->getId() !== null) {
            $existing = $this->entityManager->find(TripOrderEntity::class, $tripOrder->getId());
            if ($existing !== null) {
                $existing->updateFromDomain($tripOrder);
                $byId = [];
                foreach ($tripOrder->getParticipants() as $dp) {
                    if ($dp->getId() !== null) {
                        $byId[$dp->getId()] = $dp;
                    }
                }
                foreach ($existing->getParticipants() as $ep) {
                    $pId = $ep->getId();
                    if ($pId !== null && isset($byId[$pId])) {
                        $dp = $byId[$pId];
                        $ep->setApproved($dp->isApproved());
                        $ep->setFinalPrice($dp->getFinalPrice());
                        $ep->setPickupPoint(
                            $dp->getPickupPointId() !== null
                                ? $this->entityManager->getReference(PickupPointEntity::class, $dp->getPickupPointId())
                                : null
                        );
                    }
                }
                foreach ($tripOrder->getParticipants() as $dp) {
                    if ($dp->getId() === null) {
                        $pickupPoint = $dp->getPickupPointId() !== null
                            ? $this->entityManager->getReference(PickupPointEntity::class, $dp->getPickupPointId())
                            : null;
                        $existing->addParticipant(new TripOrderParticipantEntity(
                            tripOrder: $existing,
                            pickupPoint: $pickupPoint,
                            name: $dp->getName(),
                            finalPrice: $dp->getFinalPrice(),
                            isApproved: $dp->isApproved(),
                            isPaid: $dp->isPaid(),
                            userId: $dp->getUserId(),
                            passportData: $dp->getPassportData(),
                            inviteToken: $dp->getInviteToken(),
                        ));
                    }
                }
                $this->entityManager->flush();

                return $existing->toDomain();
            }
        }

        $tour = $this->entityManager->find(TourEntity::class, $tripOrder->getTourId());
        if ($tour === null) {
            throw TourNotFoundException::withId($tripOrder->getTourId());
        }

        $entity = new TripOrderEntity(
            tour: $tour,
            inviteCode: $tripOrder->getInviteCode(),
            status: $tripOrder->getStatus(),
            paymentDeadline: $tripOrder->getPaymentDeadline(),
            travelersCount: $tripOrder->getTravelersCount(),
            daysCount: $tripOrder->getDaysCount(),
            departureDate: $tripOrder->getDepartureDate(),
            selectedOptions: $tripOrder->getSelectedOptions(),
            transferOption: $tripOrder->getTransferOption(),
            flightOption: $tripOrder->getFlightOption(),
            accommodationOption: $tripOrder->getAccommodationOption(),
            paymentMode: $tripOrder->getPaymentMode(),
            totalPrice: $tripOrder->getTotalPrice(),
            tickets: $tripOrder->getTickets(),
        );

        foreach ($tripOrder->getParticipants() as $participant) {
            $pickupPoint = $participant->getPickupPointId() !== null
                ? $this->entityManager->getReference(PickupPointEntity::class, $participant->getPickupPointId())
                : null;
            $entity->addParticipant(new TripOrderParticipantEntity(
                tripOrder: $entity,
                pickupPoint: $pickupPoint,
                name: $participant->getName(),
                finalPrice: $participant->getFinalPrice(),
                isApproved: $participant->isApproved(),
                isPaid: $participant->isPaid(),
                userId: $participant->getUserId(),
                passportData: $participant->getPassportData(),
                inviteToken: $participant->getInviteToken(),
            ));
        }

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity->toDomain();
    }
}
