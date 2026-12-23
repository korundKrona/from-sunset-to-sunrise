<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\PackingItem;

final readonly class PackingItemDTO
{
    public function __construct(
        public ?int $id,
        public string $category,
        public string $title,
        public string $status,
        public ?string $seasonNote = null,
    ) {
    }

    public static function from(PackingItem $item): self
    {
        return new self(
            id: $item->getId(),
            category: $item->getCategory(),
            title: $item->getTitle(),
            status: $item->getStatus(),
            seasonNote: $item->getSeasonNote(),
        );
    }
}
