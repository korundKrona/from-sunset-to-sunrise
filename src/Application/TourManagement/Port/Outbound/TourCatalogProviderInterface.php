<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Port\Outbound;

use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\TourCatalogItemDTO;

interface TourCatalogProviderInterface
{
    /**
     * @return list<TourCatalogItemDTO>
     */
    public function search(SearchToursQuery $query): array;
}
