<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class SearchToursResponse
{
    /**
     * @param list<TourItemResponse> $items
     */
    public function __construct(
        public int $total,
        public array $items,
    ) {
    }

    /**
     * @param list<TourCatalogItemDTO> $items
     */
    public static function from(array $items): self
    {
        return new self(
            total: count($items),
            items: array_map(
                static fn (TourCatalogItemDTO $item): TourItemResponse => TourItemResponse::from($item),
                $items,
            ),
        );
    }
}
