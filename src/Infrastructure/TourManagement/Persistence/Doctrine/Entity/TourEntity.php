<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\TourManagement\DTO\TourCatalogItemDTO;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\CityEntity;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\UserEntity;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tours')]
class TourEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: UserEntity::class)]
    #[ORM\JoinColumn(name: 'operator_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private UserEntity $operator;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'base_price', type: 'decimal', precision: 10, scale: 2)]
    private string $basePrice;

    #[ORM\ManyToOne(targetEntity: CityEntity::class)]
    #[ORM\JoinColumn(name: 'start_city_id', referencedColumnName: 'id', nullable: false, onDelete: 'RESTRICT')]
    private CityEntity $startCity;

    #[ORM\Column(name: 'end_city', type: 'string', length: 255)]
    private string $endCity;

    /** @var list<array{lat: float, lng: float}> */
    #[ORM\Column(name: 'route_polyline', type: 'json')]
    private array $routePolyline = [];

    /** @var list<string> */
    #[ORM\Column(name: 'included_services', type: 'json')]
    private array $includedServices = [];

    #[ORM\Column(name: 'en_route_pickup', type: 'boolean', options: ['default' => false])]
    private bool $enRoutePickup = false;

    #[ORM\Column(name: 'available_seats', type: 'integer', options: ['default' => 0])]
    private int $availableSeats = 0;

    #[ORM\Column(name: 'online_payment', type: 'boolean', options: ['default' => false])]
    private bool $onlinePayment = false;

    #[ORM\Column(name: 'image_url', type: 'string', length: 2048, nullable: true)]
    private ?string $imageUrl = null;

    #[ORM\Column(name: 'short_description', type: 'string', length: 500, nullable: true)]
    private ?string $shortDescription = null;

    /** @var list<string> */
    #[ORM\Column(name: 'gallery_urls', type: 'json')]
    private array $galleryUrls = [];

    #[ORM\Column(name: 'booking_mechanics', type: 'string', length: 32, options: ['default' => 'instant'])]
    private string $bookingMechanics = 'instant';

    #[ORM\Column(name: 'offer_type', type: 'string', length: 32, options: ['default' => 'OPEN_TICKET'])]
    private string $offerType = 'OPEN_TICKET';

    #[ORM\Column(name: 'booked_participants', type: 'integer', options: ['default' => 0])]
    private int $bookedParticipants = 0;

    #[ORM\Column(name: 'min_participants', type: 'integer', options: ['default' => 1])]
    private int $minParticipants = 1;

    #[ORM\Column(name: 'tour_status', type: 'string', length: 32, options: ['default' => 'collecting'])]
    private string $tourStatus = 'collecting';

    #[ORM\Column(name: 'duration_text', type: 'string', length: 255, nullable: true)]
    private ?string $durationText = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $terms = null;

    #[ORM\Column(name: 'weather_notice', type: 'text', nullable: true)]
    private ?string $weatherNotice = null;

    #[ORM\Column(type: 'decimal', precision: 3, scale: 2, options: ['default' => '0.00'])]
    private string $rating = '0.00';

    #[ORM\Column(name: 'reviews_count', type: 'integer', options: ['default' => 0])]
    private int $reviewsCount = 0;

    /** @var list<array{code: string, title: string, price: float}> */
    #[ORM\Column(name: 'extra_options', type: 'json')]
    private array $extraOptions = [];

    /** @var Collection<int, PickupPointEntity> */
    #[ORM\OneToMany(targetEntity: PickupPointEntity::class, mappedBy: 'tour', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $pickupPoints;

    /** @var Collection<int, TourIncludedServiceEntity> */
    #[ORM\OneToMany(targetEntity: TourIncludedServiceEntity::class, mappedBy: 'tour', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $includedServiceEntities;

    /** @var Collection<int, TourDayEntity> */
    #[ORM\OneToMany(targetEntity: TourDayEntity::class, mappedBy: 'tour', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['dayNumber' => 'ASC'])]
    private Collection $days;

    /** @var Collection<int, TourPackingItemEntity> */
    #[ORM\OneToMany(targetEntity: TourPackingItemEntity::class, mappedBy: 'tour', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $packingItems;

    /**
     * @param list<array{lat: float, lng: float}> $routePolyline
     * @param list<string> $includedServices
     * @param list<string> $galleryUrls
     * @param list<array{code: string, title: string, price: float}> $extraOptions
     */
    public function __construct(
        UserEntity $operator,
        string $title,
        ?string $description,
        float $basePrice,
        CityEntity $startCity,
        string $endCity,
        array $routePolyline = [],
        array $includedServices = [],
        bool $enRoutePickup = false,
        int $availableSeats = 0,
        bool $onlinePayment = false,
        ?string $imageUrl = null,
        ?string $shortDescription = null,
        array $galleryUrls = [],
        string $bookingMechanics = 'instant',
        string $offerType = 'OPEN_TICKET',
        int $bookedParticipants = 0,
        int $minParticipants = 1,
        string $tourStatus = 'collecting',
        ?string $durationText = null,
        ?string $terms = null,
        ?string $weatherNotice = null,
        float $rating = 0.0,
        int $reviewsCount = 0,
        array $extraOptions = [],
    ) {
        $this->operator = $operator;
        $this->title = $title;
        $this->description = $description;
        $this->basePrice = number_format($basePrice, 2, '.', '');
        $this->startCity = $startCity;
        $this->endCity = $endCity;
        $this->routePolyline = $routePolyline;
        $this->includedServices = $includedServices;
        $this->enRoutePickup = $enRoutePickup;
        $this->availableSeats = $availableSeats;
        $this->onlinePayment = $onlinePayment;
        $this->imageUrl = $imageUrl;
        $this->shortDescription = $shortDescription;
        $this->galleryUrls = $galleryUrls;
        $this->bookingMechanics = $bookingMechanics;
        $this->offerType = $offerType;
        $this->bookedParticipants = $bookedParticipants;
        $this->minParticipants = $minParticipants;
        $this->tourStatus = $tourStatus;
        $this->durationText = $durationText;
        $this->terms = $terms;
        $this->weatherNotice = $weatherNotice;
        $this->rating = number_format($rating, 2, '.', '');
        $this->reviewsCount = $reviewsCount;
        $this->extraOptions = $extraOptions;
        $this->pickupPoints = new ArrayCollection();
        $this->includedServiceEntities = new ArrayCollection();
        $this->days = new ArrayCollection();
        $this->packingItems = new ArrayCollection();
    }

    public function addPickupPoint(PickupPointEntity $pickupPoint): void
    {
        if (!$this->pickupPoints->contains($pickupPoint)) {
            $this->pickupPoints->add($pickupPoint);
        }
    }

    public function appendRoutePoint(float $lat, float $lng): void
    {
        $this->routePolyline[] = ['lat' => $lat, 'lng' => $lng];
    }

    public function addIncludedServiceEntity(TourIncludedServiceEntity $service): void
    {
        if (!$this->includedServiceEntities->contains($service)) {
            $this->includedServiceEntities->add($service);
        }
    }

    public function addDay(TourDayEntity $day): void
    {
        if (!$this->days->contains($day)) {
            $this->days->add($day);
        }
    }

    public function addPackingItem(TourPackingItemEntity $item): void
    {
        if (!$this->packingItems->contains($item)) {
            $this->packingItems->add($item);
        }
    }

    /**
     * @param list<array{lat: float, lng: float}> $routePolyline
     * @param list<string> $includedServices
     * @param list<string> $galleryUrls
     * @param list<array{code: string, title: string, price: float}> $extraOptions
     */
    public function updateDetails(
        UserEntity $operator,
        string $title,
        ?string $description,
        float $basePrice,
        CityEntity $startCity,
        string $endCity,
        array $routePolyline,
        array $includedServices,
        bool $enRoutePickup,
        int $availableSeats,
        bool $onlinePayment,
        ?string $imageUrl,
        ?string $shortDescription,
        array $galleryUrls,
        string $bookingMechanics,
        string $offerType,
        int $bookedParticipants,
        int $minParticipants,
        string $tourStatus,
        ?string $durationText,
        ?string $terms,
        ?string $weatherNotice,
        float $rating,
        int $reviewsCount,
        array $extraOptions = [],
    ): void {
        $this->operator = $operator;
        $this->title = $title;
        $this->description = $description;
        $this->basePrice = number_format($basePrice, 2, '.', '');
        $this->startCity = $startCity;
        $this->endCity = $endCity;
        $this->routePolyline = $routePolyline;
        $this->includedServices = $includedServices;
        $this->enRoutePickup = $enRoutePickup;
        $this->availableSeats = $availableSeats;
        $this->onlinePayment = $onlinePayment;
        $this->imageUrl = $imageUrl;
        $this->shortDescription = $shortDescription;
        $this->galleryUrls = $galleryUrls;
        $this->bookingMechanics = $bookingMechanics;
        $this->offerType = $offerType;
        $this->bookedParticipants = $bookedParticipants;
        $this->minParticipants = $minParticipants;
        $this->tourStatus = $tourStatus;
        $this->durationText = $durationText;
        $this->terms = $terms;
        $this->weatherNotice = $weatherNotice;
        $this->rating = number_format($rating, 2, '.', '');
        $this->reviewsCount = $reviewsCount;
        $this->extraOptions = $extraOptions;
        $this->pickupPoints->clear();
        $this->includedServiceEntities->clear();
        $this->days->clear();
        $this->packingItems->clear();
    }

    public function toDomain(): Tour
    {
        $routePolyline = array_map(
            static fn (array $point): GeoPoint => new GeoPoint((float) $point['lat'], (float) $point['lng']),
            $this->routePolyline,
        );

        $pickupPoints = [];
        foreach ($this->pickupPoints as $pickupPoint) {
            $pickupPoints[] = $pickupPoint->toDomain();
        }

        $includedServiceItems = [];
        foreach ($this->includedServiceEntities as $service) {
            $includedServiceItems[] = $service->toDomain();
        }

        $days = [];
        foreach ($this->days as $day) {
            $days[] = $day->toDomain();
        }

        $packingItems = [];
        foreach ($this->packingItems as $item) {
            $packingItems[] = $item->toDomain();
        }

        return new Tour(
            id: $this->id,
            operatorId: (int) $this->operator->getId(),
            title: $this->title,
            description: $this->description,
            basePrice: (float) $this->basePrice,
            startCity: new City($this->startCity->getId(), $this->startCity->getName()),
            endCity: new City(null, $this->endCity),
            routePolyline: $routePolyline,
            pickupPoints: $pickupPoints,
            includedServices: $this->includedServices,
            enRoutePickup: $this->enRoutePickup,
            availableSeats: $this->availableSeats,
            onlinePayment: $this->onlinePayment,
            imageUrl: $this->imageUrl,
            shortDescription: $this->shortDescription,
            galleryUrls: $this->galleryUrls,
            bookingMechanics: $this->bookingMechanics,
            offerType: $this->offerType,
            bookedParticipants: $this->bookedParticipants,
            minParticipants: $this->minParticipants,
            tourStatus: $this->tourStatus,
            durationText: $this->durationText,
            terms: $this->terms,
            weatherNotice: $this->weatherNotice,
            rating: (float) $this->rating,
            reviewsCount: $this->reviewsCount,
            includedServiceItems: $includedServiceItems,
            days: $days,
            packingItems: $packingItems,
            extraOptions: $this->extraOptions,
        );
    }

    public function toCatalogItemDTO(): TourCatalogItemDTO
    {
        $routePolyline = array_map(
            static fn (array $point): GeoPoint => new GeoPoint((float) $point['lat'], (float) $point['lng']),
            $this->routePolyline,
        );

        return new TourCatalogItemDTO(
            id: (string) $this->id,
            title: $this->title,
            description: $this->description,
            basePrice: (float) $this->basePrice,
            startCity: new City($this->startCity->getId(), $this->startCity->getName()),
            endCity: new City(null, $this->endCity),
            includedServices: $this->includedServices,
            enRoutePickup: $this->enRoutePickup,
            availableSeats: $this->availableSeats,
            onlinePayment: $this->onlinePayment,
            imageUrl: $this->imageUrl,
            routePolyline: $routePolyline,
            bookingMechanics: $this->bookingMechanics,
            bookedParticipants: $this->bookedParticipants,
            minParticipants: $this->minParticipants,
            tourStatus: $this->tourStatus,
        );
    }
}
