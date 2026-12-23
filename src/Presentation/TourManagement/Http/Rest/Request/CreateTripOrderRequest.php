<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest\Request;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateTripOrderRequest
{
    /**
     * @param list<array{code: string, title: string, price: float}> $selectedOptions
     * @param array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null $transferOption
     * @param array{enabled: bool, title: ?string, price: float}|null $flightOption
     * @param array{enabled: bool, title: ?string, price: float}|null $accommodationOption
     * @param list<array{userId?: ?int, name: string, pickupPointId?: ?int, passportData?: ?string, splitInvite?: bool}> $participants
     */
    public function __construct(
        #[Assert\Positive]
        public int $tourId,
        #[Assert\Positive]
        public int $userId,
        #[Assert\Positive]
        public ?int $pickupPointId = null,
        #[Assert\Length(max: 255)]
        public ?string $customPickupCity = null,
        #[Assert\Range(min: -90, max: 90)]
        public ?float $customPickupLat = null,
        #[Assert\Range(min: -180, max: 180)]
        public ?float $customPickupLng = null,
        #[Assert\Length(max: 64)]
        public ?string $inviteCode = null,
        #[Assert\Positive]
        public int $travelersCount = 1,
        #[Assert\Positive]
        public int $daysCount = 1,
        #[Assert\Length(max: 10)]
        public ?string $departureDate = null,
        public array $selectedOptions = [],
        public ?array $transferOption = null,
        public ?array $flightOption = null,
        public ?array $accommodationOption = null,
        #[Assert\Choice(choices: ['full', 'split'])]
        public string $paymentMode = 'full',
        public array $participants = [],
    ) {
    }
}
