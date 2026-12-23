<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Enum\TripOrderStatus;
use App\Application\TourManagement\Domain\Model\TripOrder;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'trip_orders')]
class TripOrderEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class)]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(name: 'invite_code', type: 'string', length: 64, unique: true)]
    private string $inviteCode;

    #[ORM\Column(type: 'string', length: 32, enumType: TripOrderStatus::class, options: ['default' => 'collecting_approvals'])]
    private TripOrderStatus $status = TripOrderStatus::COLLECTING_APPROVALS;

    #[ORM\Column(name: 'payment_deadline', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $paymentDeadline = null;

    /** @var Collection<int, TripOrderParticipantEntity> */
    #[ORM\OneToMany(targetEntity: TripOrderParticipantEntity::class, mappedBy: 'tripOrder', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $participants;

    public function __construct(
        TourEntity $tour,
        string $inviteCode,
        TripOrderStatus $status = TripOrderStatus::COLLECTING_APPROVALS,
        ?\DateTimeImmutable $paymentDeadline = null,
    ) {
        $this->tour = $tour;
        $this->inviteCode = $inviteCode;
        $this->status = $status;
        $this->paymentDeadline = $paymentDeadline;
        $this->participants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function addParticipant(TripOrderParticipantEntity $participant): void
    {
        if (!$this->participants->contains($participant)) {
            $this->participants->add($participant);
        }
    }

    public function toDomain(): TripOrder
    {
        $participants = [];
        foreach ($this->participants as $participant) {
            $participants[] = $participant->toDomain();
        }

        return new TripOrder(
            id: $this->id,
            tourId: (int) $this->tour->toDomain()->getId(),
            inviteCode: $this->inviteCode,
            status: $this->status,
            paymentDeadline: $this->paymentDeadline,
            participants: $participants,
        );
    }
}
