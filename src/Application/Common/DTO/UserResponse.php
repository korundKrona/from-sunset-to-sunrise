<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

use App\Application\Common\Domain\Model\User;

final readonly class UserResponse
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $email,
        public string $role,
    ) {
    }

    public static function from(User $user): self
    {
        return new self(
            id: $user->getId(),
            name: $user->getName(),
            email: $user->getEmail(),
            role: $user->getRole()->value,
        );
    }
}
