<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\Common\Domain\Model\City;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\Common\Domain\ValueObject\GeoPoint;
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

    /** @var Collection<int, PickupPointEntity> */
    #[ORM\OneToMany(targetEntity: PickupPointEntity::class, mappedBy: 'tour', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $pickupPoints;

    /**
     * @param list<array{lat: float, lng: float}> $routePolyline
     * @param list<string> $includedServices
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
        $this->pickupPoints = new ArrayCollection();
    }

    public function addPickupPoint(PickupPointEntity $pickupPoint): void
    {
        if (!$this->pickupPoints->contains($pickupPoint)) {
            $this->pickupPoints->add($pickupPoint);
        }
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
        );
    }
}
