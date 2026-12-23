<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\PackingItem;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_packing_items')]
class TourPackingItemEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class, inversedBy: 'packingItems')]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(type: 'string', length: 32)]
    private string $category;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(type: 'string', length: 32)]
    private string $status;

    #[ORM\Column(name: 'season_note', type: 'string', length: 500, nullable: true)]
    private ?string $seasonNote = null;

    public function __construct(
        TourEntity $tour,
        string $category,
        string $title,
        string $status,
        ?string $seasonNote = null,
    ) {
        $this->tour = $tour;
        $this->category = $category;
        $this->title = $title;
        $this->status = $status;
        $this->seasonNote = $seasonNote;
    }

    public function toDomain(): PackingItem
    {
        return new PackingItem(
            id: $this->id,
            category: $this->category,
            title: $this->title,
            status: $this->status,
            seasonNote: $this->seasonNote,
        );
    }
}
