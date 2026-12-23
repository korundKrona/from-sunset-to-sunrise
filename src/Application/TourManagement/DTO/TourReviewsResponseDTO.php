<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TourReview;

final readonly class TourReviewsResponseDTO
{
    /**
     * @param list<TourReviewDTO> $items
     */
    public function __construct(
        public float $averageRating,
        public int $total,
        public int $page,
        public bool $hasMore,
        public array $items,
    ) {
    }

    /**
     * @param list<TourReview> $reviews
     */
    public static function from(
        float $averageRating,
        int $total,
        int $page,
        int $limit,
        array $reviews,
    ): self {
        return new self(
            averageRating: $averageRating,
            total: $total,
            page: $page,
            hasMore: ($page * $limit) < $total,
            items: array_map(
                static fn (TourReview $review): TourReviewDTO => TourReviewDTO::from($review),
                $reviews,
            ),
        );
    }
}
