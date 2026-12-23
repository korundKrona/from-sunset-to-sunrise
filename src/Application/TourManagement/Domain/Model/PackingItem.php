<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class PackingItem
{
    public function __construct(
        private ?int $id,
        private string $category,
        private string $title,
        private string $status,
        private ?string $seasonNote = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getSeasonNote(): ?string
    {
        return $this->seasonNote;
    }
}
