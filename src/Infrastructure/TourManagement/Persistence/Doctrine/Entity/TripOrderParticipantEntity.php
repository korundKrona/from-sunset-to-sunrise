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
    #[ORM\JoinColumn(name: 'pickup_point_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?PickupPointEntity $pickupPoint;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(name: 'is_approved', type: 'boolean', options: ['default' => false])]
    private bool $isApproved = false;

    #[ORM\Column(name: 'is_paid', type: 'boolean', options: ['default' => false])]
    private bool $isPaid = false;

    #[ORM\Column(name: 'final_price', type: 'decimal', precision: 10, scale: 2)]
    private string $finalPrice;

    #[ORM\Column(name: 'user_id', type: 'integer', nullable: true)]
    private ?int $userId = null;

    #[ORM\Column(name: 'passport_data', type: 'string', length: 255, nullable: true)]
    private ?string $passportData = null;

    #[ORM\Column(name: 'invite_token', type: 'string', length: 64, nullable: true)]
    private ?string $inviteToken = null;

    public function __construct(
        TripOrderEntity $tripOrder,
        ?PickupPointEntity $pickupPoint,
        string $name,
        float $finalPrice,
        bool $isApproved = false,
        bool $isPaid = false,
        ?int $userId = null,
        ?string $passportData = null,
        ?string $inviteToken = null,
    ) {
        $this->tripOrder = $tripOrder;
        $this->pickupPoint = $pickupPoint;
        $this->name = $name;
        $this->finalPrice = number_format($finalPrice, 2, '.', '');
        $this->isApproved = $isApproved;
        $this->isPaid = $isPaid;
        $this->userId = $userId;
        $this->passportData = $passportData;
        $this->inviteToken = $inviteToken;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setPaid(bool $isPaid): void
    {
        $this->isPaid = $isPaid;
    }

    public function setApproved(bool $isApproved): void
    {
        $this->isApproved = $isApproved;
    }

    public function setPickupPoint(?PickupPointEntity $pickupPoint): void
    {
        $this->pickupPoint = $pickupPoint;
    }

    public function setFinalPrice(float $finalPrice): void
    {
        $this->finalPrice = number_format($finalPrice, 2, '.', '');
    }

    public function toDomain(): TripOrderParticipant
    {
        return new TripOrderParticipant(
            id: $this->id,
            name: $this->name,
            pickupPointId: $this->pickupPoint?->toDomain()->getId(),
            isApproved: $this->isApproved,
            isPaid: $this->isPaid,
            finalPrice: (float) $this->finalPrice,
            userId: $this->userId,
            passportData: $this->passportData,
            inviteToken: $this->inviteToken,
        );
    }
}
