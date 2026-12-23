<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Persistence\Doctrine\Repository;

use App\Application\Common\Domain\Model\User;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\UserEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findById(int $id): ?User
    {
        $entity = $this->entityManager->find(UserEntity::class, $id);

        return $entity?->toDomain();
    }

    public function findAll(): array
    {
        /** @var list<UserEntity> $entities */
        $entities = $this->entityManager->getRepository(UserEntity::class)->findBy([], ['id' => 'ASC']);

        return array_map(
            static fn (UserEntity $entity): User => $entity->toDomain(),
            $entities,
        );
    }
}
