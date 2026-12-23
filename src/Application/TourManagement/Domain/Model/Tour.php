<?php

declare(strict_types=1);

namespace App\Application\TourManagement\Domain\Model;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Exception\InvalidTourDataException;

final class Tour
{
    /**
     * @param list<GeoPoint> $routePolyline
     * @param list<PickupPoint> $pickupPoints
     * @param list<string> $includedServices
     * @param list<string> $galleryUrls
     * @param list<IncludedService> $includedServiceItems
     * @param list<TourDay> $days
     * @param list<PackingItem> $packingItems
     * @param list<array{code: string, title: string, price: float}> $extraOptions
     */
    public function __construct(
        private ?int $id,
        private int $operatorId,
        private string $title,
        private ?string $description,
        private float $basePrice,
        private City $startCity,
        private City $endCity,
        private array $routePolyline = [],
        private array $pickupPoints = [],
        private array $includedServices = [],
        private bool $enRoutePickup = false,
        private int $availableSeats = 0,
        private bool $onlinePayment = false,
        private ?string $imageUrl = null,
        private ?string $shortDescription = null,
        private array $galleryUrls = [],
        private string $bookingMechanics = 'instant',
        private string $offerType = 'OPEN_TICKET',
        private int $bookedParticipants = 0,
        private int $minParticipants = 1,
        private string $tourStatus = 'collecting',
        private ?string $durationText = null,
        private ?string $terms = null,
        private ?string $weatherNotice = null,
        private float $rating = 0.0,
        private int $reviewsCount = 0,
        private array $includedServiceItems = [],
        private array $days = [],
        private array $packingItems = [],
        private array $extraOptions = [],
    ) {
        if (trim($title) === '') {
            throw new InvalidTourDataException('Tour title cannot be empty.');
        }

        if ($basePrice < 0.0) {
            throw new InvalidTourDataException('Tour base price cannot be negative.');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOperatorId(): int
    {
        return $this->operatorId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function getStartCity(): City
    {
        return $this->startCity;
    }

    public function getEndCity(): City
    {
        return $this->endCity;
    }

    /**
     * @return list<GeoPoint>
     */
    public function getRoutePolyline(): array
    {
        return $this->routePolyline;
    }

    /**
     * @return list<PickupPoint>
     */
    public function getPickupPoints(): array
    {
        return $this->pickupPoints;
    }

    /**
     * @return list<string>
     */
    public function getIncludedServices(): array
    {
        return $this->includedServices;
    }

    public function isEnRoutePickup(): bool
    {
        return $this->enRoutePickup;
    }

    public function getAvailableSeats(): int
    {
        return $this->availableSeats;
    }

    public function isOnlinePayment(): bool
    {
        return $this->onlinePayment;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    /**
     * @return list<string>
     */
    public function getGalleryUrls(): array
    {
        return $this->galleryUrls;
    }

    public function getBookingMechanics(): string
    {
        return $this->bookingMechanics;
    }

    public function getOfferType(): string
    {
        return $this->offerType;
    }

    public function getBookedParticipants(): int
    {
        return $this->bookedParticipants;
    }

    public function getMinParticipants(): int
    {
        return $this->minParticipants;
    }

    public function getTourStatus(): string
    {
        return $this->tourStatus;
    }

    public function getDurationText(): ?string
    {
        return $this->durationText;
    }

    public function getTerms(): ?string
    {
        return $this->terms;
    }

    public function getWeatherNotice(): ?string
    {
        return $this->weatherNotice;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function getReviewsCount(): int
    {
        return $this->reviewsCount;
    }

    /**
     * @return list<IncludedService>
     */
    public function getIncludedServiceItems(): array
    {
        return $this->includedServiceItems;
    }

    /**
     * @return list<TourDay>
     */
    public function getDays(): array
    {
        return $this->days;
    }

    /**
     * @return list<PackingItem>
     */
    public function getPackingItems(): array
    {
        return $this->packingItems;
    }

    /**
     * @return list<array{code: string, title: string, price: float}>
     */
    public function getExtraOptions(): array
    {
        return $this->extraOptions;
    }
}
