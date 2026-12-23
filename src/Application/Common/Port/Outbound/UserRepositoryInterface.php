<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Outbound;

use App\Application\Common\Domain\Model\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    /**
     * @return list<User>
     */
    public function findAll(): array;
}
