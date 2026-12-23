<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\TourDay;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_days')]
class TourDayEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class, inversedBy: 'days')]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(name: 'day_number', type: 'integer')]
    private int $dayNumber;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(name: 'departure_time', type: 'string', length: 16, nullable: true)]
    private ?string $departureTime = null;

    #[ORM\Column(name: 'arrival_location', type: 'string', length: 255, nullable: true)]
    private ?string $arrivalLocation = null;

    #[ORM\Column(name: 'arrival_time', type: 'string', length: 16, nullable: true)]
    private ?string $arrivalTime = null;

    #[ORM\Column(name: 'city_pickup_status', type: 'string', length: 32, options: ['default' => 'included'])]
    private string $cityPickupStatus = 'included';

    #[ORM\Column(name: 'city_pickup_price', type: 'decimal', precision: 10, scale: 2, options: ['default' => '0.00'])]
    private string $cityPickupPrice = '0.00';

    /** @var Collection<int, TourActivityEntity> */
    #[ORM\OneToMany(targetEntity: TourActivityEntity::class, mappedBy: 'tourDay', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $activities;

    public function __construct(
        TourEntity $tour,
        int $dayNumber,
        string $title,
        ?string $departureTime = null,
        ?string $arrivalLocation = null,
        ?string $arrivalTime = null,
        string $cityPickupStatus = 'included',
        float $cityPickupPrice = 0.0,
    ) {
        $this->tour = $tour;
        $this->dayNumber = $dayNumber;
        $this->title = $title;
        $this->departureTime = $departureTime;
        $this->arrivalLocation = $arrivalLocation;
        $this->arrivalTime = $arrivalTime;
        $this->cityPickupStatus = $cityPickupStatus;
        $this->cityPickupPrice = number_format($cityPickupPrice, 2, '.', '');
        $this->activities = new ArrayCollection();
    }

    public function addActivity(TourActivityEntity $activity): void
    {
        if (!$this->activities->contains($activity)) {
            $this->activities->add($activity);
        }
    }

    public function toDomain(): TourDay
    {
        $activities = [];
        foreach ($this->activities as $activity) {
            $activities[] = $activity->toDomain();
        }

        return new TourDay(
            id: $this->id,
            dayNumber: $this->dayNumber,
            title: $this->title,
            departureTime: $this->departureTime,
            arrivalLocation: $this->arrivalLocation,
            arrivalTime: $this->arrivalTime,
            cityPickupStatus: $this->cityPickupStatus,
            cityPickupPrice: (float) $this->cityPickupPrice,
            activities: $activities,
        );
    }
}
