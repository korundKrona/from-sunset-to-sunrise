<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Repository;

use App\Application\TourManagement\Port\Outbound\TourReviewRepositoryInterface;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourReviewEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineTourReviewRepository implements TourReviewRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findPaginatedByTourId(int $tourId, int $page, int $limit): array
    {
        $summary = $this->entityManager->createQueryBuilder()
            ->select('COUNT(r.id) AS total', 'COALESCE(AVG(r.rating), 0) AS averageRating')
            ->from(TourReviewEntity::class, 'r')
            ->where('r.tour = :tourId')
            ->setParameter('tourId', $tourId)
            ->getQuery()
            ->getSingleResult();

        $total = (int) $summary['total'];
        $averageRating = round((float) $summary['averageRating'], 2);

        /** @var list<TourReviewEntity> $entities */
        $entities = $this->entityManager->createQueryBuilder()
            ->select('r')
            ->from(TourReviewEntity::class, 'r')
            ->where('r.tour = :tourId')
            ->setParameter('tourId', $tourId)
            ->orderBy('r.createdAt', 'DESC')
            ->addOrderBy('r.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'items' => array_map(
                static fn (TourReviewEntity $entity) => $entity->toDomain(),
                $entities,
            ),
            'total' => $total,
            'averageRating' => $averageRating,
        ];
    }
}
