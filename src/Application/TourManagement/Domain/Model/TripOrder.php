<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

use App\Application\TourManagement\Domain\Enum\TripOrderStatus;

final class TripOrder
{
    /**
     * @param list<TripOrderParticipant> $participants
     */
    public function __construct(
        private ?int $id,
        private int $tourId,
        private string $inviteCode,
        private TripOrderStatus $status = TripOrderStatus::COLLECTING_APPROVALS,
        private ?\DateTimeImmutable $paymentDeadline = null,
        private array $participants = [],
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

    public function addParticipant(TripOrderParticipant $participant): void
    {
        $this->participants[] = $participant;
    }

    public function moveToAwaitingPayment(\DateTimeImmutable $paymentDeadline): void
    {
        $this->status = TripOrderStatus::AWAITING_PAYMENT;
        $this->paymentDeadline = $paymentDeadline;
    }

    public function confirm(): void
    {
        $this->status = TripOrderStatus::CONFIRMED;
    }

    public function cancel(): void
    {
        $this->status = TripOrderStatus::CANCELLED;
    }
}
