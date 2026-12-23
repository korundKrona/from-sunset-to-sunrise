<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

final readonly class CreateTripOrderCommand
{
    /**
     * @param list<array{code: string, title: string, price: float}> $selectedOptions
     * @param array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null $transferOption
     * @param array{enabled: bool, title: ?string, price: float}|null $flightOption
     * @param array{enabled: bool, title: ?string, price: float}|null $accommodationOption
     * @param list<array{userId?: ?int, name: string, pickupPointId?: ?int, passportData?: ?string, splitInvite?: bool}> $participants
     */
    public function __construct(
        public int $tourId,
        public int $userId,
        public ?int $pickupPointId = null,
        public ?string $customPickupCity = null,
        public ?float $customPickupLat = null,
        public ?float $customPickupLng = null,
        public ?string $inviteCode = null,
        public int $travelersCount = 1,
        public int $daysCount = 1,
        public ?string $departureDate = null,
        public array $selectedOptions = [],
        public ?array $transferOption = null,
        public ?array $flightOption = null,
        public ?array $accommodationOption = null,
        public string $paymentMode = 'full',
        public array $participants = [],
    ) {
    }
}
