<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\Persistence\Doctrine\Entity;

use App\Application\TourManagement\Domain\Model\TourActivity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_activities')]
class TourActivityEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TourDayEntity::class, inversedBy: 'activities')]
    #[ORM\JoinColumn(name: 'tour_day_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private TourDayEntity $tourDay;

    #[ORM\Column(name: 'start_time', type: 'string', length: 16)]
    private string $startTime;

    #[ORM\Column(name: 'end_time', type: 'string', length: 16, nullable: true)]
    private ?string $endTime = null;

    #[ORM\Column(type: 'string', length: 32)]
    private string $type;

    #[ORM\Column(type: 'string', length: 255)]
    private string $title;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $location = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'payment_status', type: 'string', length: 32, options: ['default' => 'included'])]
    private string $paymentStatus = 'included';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, options: ['default' => '0.00'])]
    private string $price = '0.00';

    public function __construct(
        TourDayEntity $tourDay,
        string $startTime,
        ?string $endTime,
        string $type,
        string $title,
        ?string $location = null,
        ?string $description = null,
        string $paymentStatus = 'included',
        float $price = 0.0,
    ) {
        $this->tourDay = $tourDay;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->type = $type;
        $this->title = $title;
        $this->location = $location;
        $this->description = $description;
        $this->paymentStatus = $paymentStatus;
        $this->price = number_format($price, 2, '.', '');
    }

    public function toDomain(): TourActivity
    {
        return new TourActivity(
            id: $this->id,
            startTime: $this->startTime,
            endTime: $this->endTime,
            type: $this->type,
            title: $this->title,
            location: $this->location,
            description: $this->description,
            paymentStatus: $this->paymentStatus,
            price: (float) $this->price,
        );
    }
}
