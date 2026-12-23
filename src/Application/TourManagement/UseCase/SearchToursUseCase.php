<?php

declare(strict_types=1);

namespace App\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\SearchToursResponse;
use App\Application\TourManagement\Port\Inbound\SearchToursUseCaseInterface;
use App\Application\TourManagement\Port\Outbound\TourCatalogProviderInterface;

final readonly class SearchToursUseCase implements SearchToursUseCaseInterface
{
    public function __construct(
        private TourCatalogProviderInterface $tourCatalogProvider,
    ) {
    }

    public function execute(SearchToursQuery $query): SearchToursResponse
    {
        return SearchToursResponse::from(
            $this->tourCatalogProvider->search($query),
        );
    }
}
