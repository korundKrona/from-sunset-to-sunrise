<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class TripOrderParticipant
{
    public function __construct(
        private ?int $id,
        private string $name,
        private ?int $pickupPointId = null,
        private bool $isApproved = false,
        private bool $isPaid = false,
        private float $finalPrice = 0.0,
        private ?int $userId = null,
        private ?string $passportData = null,
        private ?string $inviteToken = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPickupPointId(): ?int
    {
        return $this->pickupPointId;
    }

    public function isApproved(): bool
    {
        return $this->isApproved;
    }

    public function isPaid(): bool
    {
        return $this->isPaid;
    }

    public function getFinalPrice(): float
    {
        return $this->finalPrice;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getPassportData(): ?string
    {
        return $this->passportData;
    }

    public function getInviteToken(): ?string
    {
        return $this->inviteToken;
    }

    public function approve(int $pickupPointId, float $finalPrice): void
    {
        $this->pickupPointId = $pickupPointId;
        $this->finalPrice = $finalPrice;
        $this->isApproved = true;
    }

    public function markPaid(): void
    {
        $this->isPaid = true;
    }

    public function updateFinalPrice(float $finalPrice): void
    {
        $this->finalPrice = $finalPrice;
    }
}
