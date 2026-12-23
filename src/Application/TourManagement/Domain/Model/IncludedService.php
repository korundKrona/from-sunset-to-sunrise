<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class IncludedService
{
    public function __construct(
        private ?int $id,
        private string $code,
        private string $title,
        private ?string $description = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
