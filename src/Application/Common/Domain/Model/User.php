<?php

declare(strict_types=1);

namespace App\Application\Common\Domain\Model;

use App\Application\Common\Domain\Enum\UserRole;

final class User
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $email,
        private UserRole $role,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function isTourOperator(): bool
    {
        return $this->role === UserRole::TOUR_OPERATOR;
    }
}
