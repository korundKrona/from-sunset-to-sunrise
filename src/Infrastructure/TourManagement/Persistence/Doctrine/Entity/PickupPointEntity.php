<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'pickup_points')]
class PickupPointEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourEntity::class, inversedBy: 'pickupPoints')]
    #[ORM\JoinColumn(name: 'tour_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourEntity $tour;

    #[ORM\Column(name: 'city_name', type: 'string', length: 255)]
    private string $cityName;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private string $lat;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 7)]
    private string $lng;

    #[ORM\Column(name: 'price_modifier', type: 'decimal', precision: 10, scale: 2, options: ['default' => '0.00'])]
    private string $priceModifier = '0.00';

    #[ORM\Column(name: 'added_minutes', type: 'integer', options: ['default' => 0])]
    private int $addedMinutes = 0;

    public function __construct(
        TourEntity $tour,
        string $cityName,
        float $lat,
        float $lng,
        float $priceModifier = 0.0,
        int $addedMinutes = 0,
    ) {
        $this->tour = $tour;
        $this->cityName = $cityName;
        $this->lat = number_format($lat, 7, '.', '');
        $this->lng = number_format($lng, 7, '.', '');
        $this->priceModifier = number_format($priceModifier, 2, '.', '');
        $this->addedMinutes = $addedMinutes;
    }

    public function toDomain(): PickupPoint
    {
        return new PickupPoint(
            id: $this->id,
            cityName: $this->cityName,
            coordinates: new GeoPoint((float) $this->lat, (float) $this->lng),
            priceModifier: (float) $this->priceModifier,
            addedMinutes: $this->addedMinutes,
        );
    }
}
