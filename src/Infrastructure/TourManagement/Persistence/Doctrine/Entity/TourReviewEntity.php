<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\TourReview;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_reviews')]
class TourReviewEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class)]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(name: 'author_name', type: 'string', length: 255)]
    private string $authorName;

    #[ORM\Column(name: 'author_avatar', type: 'string', length: 2048, nullable: true)]
    private ?string $authorAvatar = null;

    #[ORM\Column(type: 'integer')]
    private int $rating;

    #[ORM\Column(name: 'created_at', type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'text')]
    private string $text;

    /** @var list<string> */
    #[ORM\Column(type: 'json')]
    private array $photos = [];

    #[ORM\Column(name: 'is_verified', type: 'boolean', options: ['default' => false])]
    private bool $isVerified = false;

    #[ORM\Column(name: 'operator_reply', type: 'text', nullable: true)]
    private ?string $operatorReply = null;

    /**
     * @param list<string> $photos
     */
    public function __construct(
        TourEntity $tour,
        string $authorName,
        ?string $authorAvatar,
        int $rating,
        \DateTimeImmutable $createdAt,
        string $text,
        array $photos = [],
        bool $isVerified = false,
        ?string $operatorReply = null,
    ) {
        $this->tour = $tour;
        $this->authorName = $authorName;
        $this->authorAvatar = $authorAvatar;
        $this->rating = $rating;
        $this->createdAt = $createdAt;
        $this->text = $text;
        $this->photos = $photos;
        $this->isVerified = $isVerified;
        $this->operatorReply = $operatorReply;
    }

    public function toDomain(): TourReview
    {
        return new TourReview(
            id: $this->id,
            tourId: (int) $this->tour->toDomain()->getId(),
            authorName: $this->authorName,
            authorAvatar: $this->authorAvatar,
            rating: $this->rating,
            createdAt: $this->createdAt,
            text: $this->text,
            photos: $this->photos,
            isVerified: $this->isVerified,
            operatorReply: $this->operatorReply,
        );
    }
}
