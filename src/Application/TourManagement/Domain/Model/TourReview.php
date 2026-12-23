<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class TourReview
{
    /**
     * @param list<string> $photos
     */
    public function __construct(
        private ?int $id,
        private int $tourId,
        private string $authorName,
        private ?string $authorAvatar,
        private int $rating,
        private \DateTimeImmutable $createdAt,
        private string $text,
        private array $photos = [],
        private bool $isVerified = false,
        private ?string $operatorReply = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTourId(): int
    {
        return $this->tourId;
    }

    public function getAuthorName(): string
    {
        return $this->authorName;
    }

    public function getAuthorAvatar(): ?string
    {
        return $this->authorAvatar;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getText(): string
    {
        return $this->text;
    }

    /**
     * @return list<string>
     */
    public function getPhotos(): array
    {
        return $this->photos;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function getOperatorReply(): ?string
    {
        return $this->operatorReply;
    }
}
