<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\TripOrderParticipant;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'participants')]
class TripOrderParticipantEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TripOrderEntity::class, inversedBy: 'participants')]
    #[ORM\JoinColumn(name: 'trip_order_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TripOrderEntity $tripOrder;

    #[ORM\ManyToOne(targetEntity: PickupPointEntity::class)]
    #[ORM\JoinColumn(name: 'pickup_point_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private PickupPointEntity $pickupPoint;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(name: 'is_approved', type: 'boolean', options: ['default' => false])]
    private bool $isApproved = false;

    #[ORM\Column(name: 'is_paid', type: 'boolean', options: ['default' => false])]
    private bool $isPaid = false;

    #[ORM\Column(name: 'final_price', type: 'decimal', precision: 10, scale: 2)]
    private string $finalPrice;

    public function __construct(
        TripOrderEntity $tripOrder,
        PickupPointEntity $pickupPoint,
        string $name,
        float $finalPrice,
        bool $isApproved = false,
        bool $isPaid = false,
    ) {
        $this->tripOrder = $tripOrder;
        $this->pickupPoint = $pickupPoint;
        $this->name = $name;
        $this->finalPrice = number_format($finalPrice, 2, '.', '');
        $this->isApproved = $isApproved;
        $this->isPaid = $isPaid;
    }

    public function toDomain(): TripOrderParticipant
    {
        return new TripOrderParticipant(
            id: $this->id,
            name: $this->name,
            pickupPointId: (int) $this->pickupPoint->toDomain()->getId(),
            isApproved: $this->isApproved,
            isPaid: $this->isPaid,
            finalPrice: (float) $this->finalPrice,
        );
    }
}
