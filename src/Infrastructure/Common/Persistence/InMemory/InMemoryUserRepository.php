<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Persistence\InMemory;

use App\Application\Common\Domain\Enum\UserRole;
use App\Application\Common\Domain\Model\User;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;

final class InMemoryUserRepository implements UserRepositoryInterface
{
    /** @var array<int, User> */
    private array $users;

    public function __construct()
    {
        $this->users = [
            1 => new User(1, 'Altai Travel', 'operator@example.com', UserRole::TOUR_OPERATOR),
            2 => new User(2, 'Ivan Petrov', 'user@example.com', UserRole::USER),
        ];
    }

    public function findById(int $id): ?User
    {
        return $this->users[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->users);
    }
}
