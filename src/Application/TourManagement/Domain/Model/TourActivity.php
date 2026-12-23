<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

final class TourActivity
{
    public function __construct(
        private ?int $id,
        private string $startTime,
        private ?string $endTime,
        private string $type,
        private string $title,
        private ?string $location = null,
        private ?string $description = null,
        private string $paymentStatus = 'included',
        private float $price = 0.0,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function getEndTime(): ?string
    {
        return $this->endTime;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPaymentStatus(): string
    {
        return $this->paymentStatus;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}
