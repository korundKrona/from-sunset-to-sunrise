<?php

declare(strict_types=1);

namespace App\Application\TourManagement\DTO;

use App\Application\TourManagement\Domain\Model\TripOrder;
use App\Application\TourManagement\Domain\Model\TripOrderParticipant;

final readonly class TripOrderResponse
{
    /**
     * @param list<TripOrderParticipantResponse> $participants
     * @param list<array{code: string, title: string, price: float}> $selected_options
     * @param array{enabled: bool, passengers: int, sharedGroup: bool, price: float}|null $transfer_option
     * @param array{enabled: bool, title: ?string, price: float}|null $flight_option
     * @param array{enabled: bool, title: ?string, price: float}|null $accommodation_option
     * @param list<array{ticketCode: string, participantName: string, issuedAt: string}> $tickets
     */
    public function __construct(
        public ?int $id,
        public int $tour_id,
        public string $invite_code,
        public string $status,
        public ?string $payment_deadline,
        public array $participants,
        public int $travelers_count = 1,
        public int $days_count = 1,
        public ?string $departure_date = null,
        public array $selected_options = [],
        public ?array $transfer_option = null,
        public ?array $flight_option = null,
        public ?array $accommodation_option = null,
        public string $payment_mode = 'full',
        public float $total_price = 0.0,
        public array $tickets = [],
    ) {
    }

    public static function from(TripOrder $tripOrder): self
    {
        return new self(
            id: $tripOrder->getId(),
            tour_id: $tripOrder->getTourId(),
            invite_code: $tripOrder->getInviteCode(),
            status: $tripOrder->getStatus()->value,
            payment_deadline: $tripOrder->getPaymentDeadline()?->format(\DateTimeInterface::ATOM),
            participants: array_map(
                static fn (TripOrderParticipant $participant): TripOrderParticipantResponse => TripOrderParticipantResponse::from($participant),
                $tripOrder->getParticipants(),
            ),
            travelers_count: $tripOrder->getTravelersCount(),
            days_count: $tripOrder->getDaysCount(),
            departure_date: $tripOrder->getDepartureDate(),
            selected_options: $tripOrder->getSelectedOptions(),
            transfer_option: $tripOrder->getTransferOption(),
            flight_option: $tripOrder->getFlightOption(),
            accommodation_option: $tripOrder->getAccommodationOption(),
            payment_mode: $tripOrder->getPaymentMode(),
            total_price: $tripOrder->getTotalPrice(),
            tickets: $tripOrder->getTickets(),
        );
    }
}
