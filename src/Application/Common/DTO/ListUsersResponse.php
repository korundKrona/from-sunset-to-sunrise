<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

use App\Application\Common\Domain\Model\User;

final readonly class ListUsersResponse
{
    /**
     * @param list<UserResponse> $items
     */
    public function __construct(
        public int $total,
        public array $items,
    ) {
    }

    /**
     * @param list<User> $users
     */
    public static function from(array $users): self
    {
        return new self(
            total: count($users),
            items: array_map(
                static fn (User $user): UserResponse => UserResponse::from($user),
                $users,
            ),
        );
    }
}
