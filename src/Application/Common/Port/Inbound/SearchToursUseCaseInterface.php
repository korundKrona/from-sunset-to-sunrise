<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Inbound;

use App\Application\Common\DTO\SearchToursQuery;
use App\Application\Common\DTO\SearchToursResponse;

interface SearchToursUseCaseInterface
{
    public function execute(SearchToursQuery $query): SearchToursResponse;
}
