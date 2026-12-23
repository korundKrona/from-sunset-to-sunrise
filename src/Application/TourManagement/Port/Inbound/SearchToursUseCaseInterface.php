<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Inbound;

use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\SearchToursResponse;

interface SearchToursUseCaseInterface
{
    public function execute(SearchToursQuery $query): SearchToursResponse;
}
