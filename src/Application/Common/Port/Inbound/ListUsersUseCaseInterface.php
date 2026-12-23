<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Inbound;

use App\Application\Common\DTO\ListUsersResponse;

interface ListUsersUseCaseInterface
{
    public function execute(): ListUsersResponse;
}
