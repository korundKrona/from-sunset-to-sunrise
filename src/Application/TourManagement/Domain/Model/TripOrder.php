<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

use App\Application\TourManagement\Domain\Enum\TripOrderStatus;

final class TripOrder
{
    /**
     * @param list<TripOrderParticipant> $participants
     * @param list<array{code: string, title: string, price: float}> $selectedOptions
     * @param array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null $transferOption
     * @param array{enabled: bool, title: ?string, price: float}|null $flightOption
     * @param array{enabled: bool, title: ?string, price: float}|null $accommodationOption
     * @param list<array{ticketCode: string, participantName: string, issuedAt: string}> $tickets
     */
    public function __construct(
        private ?int $id,
        private int $tourId,
        private string $inviteCode,
        private TripOrderStatus $status = TripOrderStatus::COLLECTING_APPROVALS,
        private ?\DateTimeImmutable $paymentDeadline = null,
        private array $participants = [],
        private int $travelersCount = 1,
        private int $daysCount = 1,
        private ?string $departureDate = null,
        private array $selectedOptions = [],
        private ?array $transferOption = null,
        private ?array $flightOption = null,
        private ?array $accommodationOption = null,
        private string $paymentMode = 'full',
        private float $totalPrice = 0.0,
        private array $tickets = [],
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

    public function getInviteCode(): string
    {
        return $this->inviteCode;
    }

    public function getStatus(): TripOrderStatus
    {
        return $this->status;
    }

    public function getPaymentDeadline(): ?\DateTimeImmutable
    {
        return $this->paymentDeadline;
    }

    /**
     * @return list<TripOrderParticipant>
     */
    public function getParticipants(): array
    {
        return $this->participants;
    }

    public function getTravelersCount(): int
    {
        return $this->travelersCount;
    }

    public function getDaysCount(): int
    {
        return $this->daysCount;
    }

    public function getDepartureDate(): ?string
    {
        return $this->departureDate;
    }

    /**
     * @return list<array{code: string, title: string, price: float}>
     */
    public function getSelectedOptions(): array
    {
        return $this->selectedOptions;
    }

    /**
     * @return array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null
     */
    public function getTransferOption(): ?array
    {
        return $this->transferOption;
    }

    /**
     * @return array{enabled: bool, title: ?string, price: float}|null
     */
    public function getFlightOption(): ?array
    {
        return $this->flightOption;
    }

    /**
     * @return array{enabled: bool, title: ?string, price: float}|null
     */
    public function getAccommodationOption(): ?array
    {
        return $this->accommodationOption;
    }

    public function getPaymentMode(): string
    {
        return $this->paymentMode;
    }

    public function getTotalPrice(): float
    {
        return $this->totalPrice;
    }

    /**
     * @return list<array{ticketCode: string, participantName: string, issuedAt: string}>
     */
    public function getTickets(): array
    {
        return $this->tickets;
    }

    public function confirmByOperator(\DateTimeImmutable $deadline): void
    {
        $this->status = TripOrderStatus::AWAITING_PAYMENT;
        $this->paymentDeadline = $deadline;
    }

    public function addParticipantAndRecalculateSplit(TripOrderParticipant $participant): void
    {
        $this->participants[] = $participant;
        $count = max(1, count($this->participants));
        $share = round($this->totalPrice / $count, 2);

        foreach ($this->participants as $existing) {
            $existing->updateFinalPrice($share);
        }
    }

    public function payFull(\DateTimeImmutable $now): void
    {
        foreach ($this->participants as $participant) {
            $participant->markPaid();
        }
        $this->confirmAndIssueTickets($now);
    }

    public function payParticipant(int $participantId, \DateTimeImmutable $now): void
    {
        foreach ($this->participants as $participant) {
            if ($participant->getId() === $participantId) {
                $participant->markPaid();
            }
        }

        $allPaid = $this->participants !== [];
        foreach ($this->participants as $participant) {
            if (!$participant->isPaid()) {
                $allPaid = false;
                break;
            }
        }

        if ($allPaid) {
            $this->confirmAndIssueTickets($now);
        }
    }

    public function confirmAndIssueTickets(\DateTimeImmutable $now): void
    {
        $this->status = TripOrderStatus::CONFIRMED;
        $issuedAt = $now->format(\DateTimeInterface::ATOM);
        $tickets = [];
        foreach ($this->participants as $idx => $participant) {
            $tickets[] = [
                'ticketCode' => sprintf('%s-T%d', $this->inviteCode, $idx + 1),
                'participantName' => $participant->getName(),
                'issuedAt' => $issuedAt,
            ];
        }
        $this->tickets = $tickets;
    }

    public function cancel(): void
    {
        $this->status = TripOrderStatus::CANCELLED;
    }
}
