<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\IncludedService;

final readonly class IncludedServiceDTO
{
    public function __construct(
        public string $code,
        public string $title,
        public ?string $description = null,
    ) {
    }

    public static function from(IncludedService $service): self
    {
        return new self(
            code: $service->getCode(),
            title: $service->getTitle(),
            description: $service->getDescription(),
        );
    }
}
