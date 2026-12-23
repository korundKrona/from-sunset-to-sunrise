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

    #[ORM\Column(name: 'travelers_count', type: 'integer', options: ['default' => 1])]
    private int $travelersCount = 1;

    #[ORM\Column(name: 'days_count', type: 'integer', options: ['default' => 1])]
    private int $daysCount = 1;

    #[ORM\Column(name: 'departure_date', type: 'string', length: 10, nullable: true)]
    private ?string $departureDate = null;

    /** @var list<array{code: string, title: string, price: float}> */
    #[ORM\Column(name: 'selected_options', type: 'json')]
    private array $selectedOptions = [];

    /** @var array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null */
    #[ORM\Column(name: 'transfer_option', type: 'json', nullable: true)]
    private ?array $transferOption = null;

    /** @var array{enabled: bool, title: ?string, price: float}|null */
    #[ORM\Column(name: 'flight_option', type: 'json', nullable: true)]
    private ?array $flightOption = null;

    /** @var array{enabled: bool, title: ?string, price: float}|null */
    #[ORM\Column(name: 'accommodation_option', type: 'json', nullable: true)]
    private ?array $accommodationOption = null;

    #[ORM\Column(name: 'payment_mode', type: 'string', length: 16, options: ['default' => 'full'])]
    private string $paymentMode = 'full';

    #[ORM\Column(name: 'total_price', type: 'decimal', precision: 10, scale: 2, options: ['default' => '0.00'])]
    private string $totalPrice = '0.00';

    /** @var list<array{ticketCode: string, participantName: string, issuedAt: string}> */
    #[ORM\Column(type: 'json')]
    private array $tickets = [];

    /** @var Collection<int, TripOrderParticipantEntity> */
    #[ORM\OneToMany(targetEntity: TripOrderParticipantEntity::class, mappedBy: 'tripOrder', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $participants;

    /**
     * @param list<array{code: string, title: string, price: float}> $selectedOptions
     * @param array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null $transferOption
     * @param array{enabled: bool, title: ?string, price: float}|null $flightOption
     * @param array{enabled: bool, title: ?string, price: float}|null $accommodationOption
     * @param list<array{ticketCode: string, participantName: string, issuedAt: string}> $tickets
     */
    public function __construct(
        TourEntity $tour,
        string $inviteCode,
        TripOrderStatus $status = TripOrderStatus::COLLECTING_APPROVALS,
        ?\DateTimeImmutable $paymentDeadline = null,
        int $travelersCount = 1,
        int $daysCount = 1,
        ?string $departureDate = null,
        array $selectedOptions = [],
        ?array $transferOption = null,
        ?array $flightOption = null,
        ?array $accommodationOption = null,
        string $paymentMode = 'full',
        float $totalPrice = 0.0,
        array $tickets = [],
    ) {
        $this->tour = $tour;
        $this->inviteCode = $inviteCode;
        $this->status = $status;
        $this->paymentDeadline = $paymentDeadline;
        $this->travelersCount = $travelersCount;
        $this->daysCount = $daysCount;
        $this->departureDate = $departureDate;
        $this->selectedOptions = $selectedOptions;
        $this->transferOption = $transferOption;
        $this->flightOption = $flightOption;
        $this->accommodationOption = $accommodationOption;
        $this->paymentMode = $paymentMode;
        $this->totalPrice = number_format($totalPrice, 2, '.', '');
        $this->tickets = $tickets;
        $this->participants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, TripOrderParticipantEntity>
     */
    public function getParticipants(): Collection
    {
        return $this->participants;
    }

    public function addParticipant(TripOrderParticipantEntity $participant): void
    {
        if (!$this->participants->contains($participant)) {
            $this->participants->add($participant);
        }
    }

    public function updateFromDomain(TripOrder $order): void
    {
        $this->status = $order->getStatus();
        $this->paymentDeadline = $order->getPaymentDeadline();
        $this->tickets = $order->getTickets();

        $paidById = [];
        foreach ($order->getParticipants() as $domainParticipant) {
            if ($domainParticipant->getId() !== null) {
                $paidById[$domainParticipant->getId()] = $domainParticipant->isPaid();
            }
        }

        foreach ($this->participants as $entityParticipant) {
            $pId = $entityParticipant->getId();
            if ($pId !== null && array_key_exists($pId, $paidById)) {
                $entityParticipant->setPaid($paidById[$pId]);
            }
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
            travelersCount: $this->travelersCount,
            daysCount: $this->daysCount,
            departureDate: $this->departureDate,
            selectedOptions: $this->selectedOptions,
            transferOption: $this->transferOption,
            flightOption: $this->flightOption,
            accommodationOption: $this->accommodationOption,
            paymentMode: $this->paymentMode,
            totalPrice: (float) $this->totalPrice,
            tickets: $this->tickets,
        );
    }
}
