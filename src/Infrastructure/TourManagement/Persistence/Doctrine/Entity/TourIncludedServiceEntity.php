<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\IncludedService;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_included_services')]
class TourIncludedServiceEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class, inversedBy: 'includedServiceEntities')]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(type: 'string', length: 64)]
    private string $code;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    public function __construct(
        TourEntity $tour,
        string $code,
        string $title,
        ?string $description = null,
    ) {
        $this->tour = $tour;
        $this->code = $code;
        $this->title = $title;
        $this->description = $description;
    }

    public function toDomain(): IncludedService
    {
        return new IncludedService(
            id: $this->id,
            code: $this->code,
            title: $this->title,
            description: $this->description,
        );
    }
}
