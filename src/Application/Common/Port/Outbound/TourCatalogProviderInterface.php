<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Outbound;

use App\Application\Common\DTO\SearchToursQuery;
use App\Application\Common\DTO\TourCatalogItemDTO;

interface TourCatalogProviderInterface
{
    /**
     * @return list<TourCatalogItemDTO>
     */
    public function search(SearchToursQuery $query): array;
}
