<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\DataProvider\Doctrine;

use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\TourCatalogItemDTO;
use App\Application\TourManagement\Port\Outbound\TourCatalogProviderInterface;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineTourCatalogProvider implements TourCatalogProviderInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function search(SearchToursQuery $query): array
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('t', 'sc')
            ->from(TourEntity::class, 't')
            ->join('t.startCity', 'sc')
            ->orderBy('t.id', 'ASC');

        if ($query->city !== null && trim($query->city) !== '') {
            $qb->andWhere('LOWER(sc.name) LIKE :city OR LOWER(t.endCity) LIKE :city')
                ->setParameter('city', '%' . mb_strtolower(trim($query->city)) . '%');
        }

        if ($query->enRoutePickup !== null) {
            $qb->andWhere('t.enRoutePickup = :enRoutePickup')
                ->setParameter('enRoutePickup', $query->enRoutePickup);
        }

        if ($query->onlinePayment !== null) {
            $qb->andWhere('t.onlinePayment = :onlinePayment')
                ->setParameter('onlinePayment', $query->onlinePayment);
        }

        if ($query->minSeats !== null) {
            $qb->andWhere('t.availableSeats >= :minSeats')
                ->setParameter('minSeats', $query->minSeats);
        }

        /** @var list<TourEntity> $entities */
        $entities = $qb->getQuery()->getResult();

        $items = [];
        foreach ($entities as $entity) {
            $dto = $entity->toCatalogItemDTO();

            if ($query->services !== []) {
                $hasAllServices = true;
                foreach ($query->services as $requiredService) {
                    if (!in_array($requiredService, $dto->includedServices, true)) {
                        $hasAllServices = false;
                        break;
                    }
                }

                if (!$hasAllServices) {
                    continue;
                }
            }

            $items[] = $dto;
        }

        return $items;
    }
}
