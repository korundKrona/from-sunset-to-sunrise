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

    public function save(TripOrder $tripOrder): TripOrder
    {
        $tour = $this->entityManager->find(TourEntity::class, $tripOrder->getTourId());
        if ($tour === null) {
            throw TourNotFoundException::withId($tripOrder->getTourId());
        }

        $entity = new TripOrderEntity(
            tour: $tour,
            inviteCode: $tripOrder->getInviteCode(),
            status: $tripOrder->getStatus(),
            paymentDeadline: $tripOrder->getPaymentDeadline(),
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
            ));
        }

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity->toDomain();
    }
}
