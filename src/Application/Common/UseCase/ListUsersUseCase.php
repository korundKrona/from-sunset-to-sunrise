<?php

declare(strict_types=1);

namespace App\Application\Common\UseCase;

use App\Application\Common\DTO\ListUsersResponse;
use App\Application\Common\Port\Inbound\ListUsersUseCaseInterface;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;

final readonly class ListUsersUseCase implements ListUsersUseCaseInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function execute(): ListUsersResponse
    {
        return ListUsersResponse::from(
            $this->userRepository->findAll(),
        );
    }
}
