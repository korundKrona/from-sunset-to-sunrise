<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TourReview;

final readonly class TourReviewDTO
{
    /**
     * @param list<string> $photos
     */
    public function __construct(
        public ?int $id,
        public string $authorName,
        public ?string $authorAvatar,
        public int $rating,
        public string $createdAt,
        public string $text,
        public array $photos = [],
        public bool $isVerified = false,
        public ?string $operatorReply = null,
    ) {
    }

    public static function from(TourReview $review): self
    {
        return new self(
            id: $review->getId(),
            authorName: $review->getAuthorName(),
            authorAvatar: $review->getAuthorAvatar(),
            rating: $review->getRating(),
            createdAt: $review->getCreatedAt()->format(\DateTimeInterface::ATOM),
            text: $review->getText(),
            photos: $review->getPhotos(),
            isVerified: $review->isVerified(),
            operatorReply: $review->getOperatorReply(),
        );
    }
}
