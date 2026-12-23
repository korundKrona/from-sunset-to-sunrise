<?php

declare(strict_types=1);

namespace App\Application\Common\UseCase;

use App\Application\Common\DTO\SearchToursQuery;
use App\Application\Common\DTO\SearchToursResponse;
use App\Application\Common\Port\Inbound\SearchToursUseCaseInterface;
use App\Application\Common\Port\Outbound\TourCatalogProviderInterface;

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
