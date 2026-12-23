<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class CreateTripOrderCommand
{
    public function __construct(
        public int $tourId,
        public ?string $inviteCode = null,
    ) {
    }
}
