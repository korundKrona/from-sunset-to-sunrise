<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

use App\Application\Common\Domain\Model\City;

final readonly class CityResponse
{
    public function __construct(
        public ?int $id,
        public string $name,
    ) {
    }

    public static function from(City $city): self
    {
        return new self(
            id: $city->getId(),
            name: $city->getName(),
        );
    }
}
