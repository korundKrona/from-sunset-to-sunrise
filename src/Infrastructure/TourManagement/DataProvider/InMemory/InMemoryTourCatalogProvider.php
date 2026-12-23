<?php

declare(strict_types=1);

namespace App\Infrastructure\TourManagement\DataProvider\InMemory;

use App\Application\Common\Domain\Model\City;
use App\Application\Common\Domain\ValueObject\GeoPoint;
use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\TourCatalogItemDTO;
use App\Application\TourManagement\Port\Outbound\TourCatalogProviderInterface;

final class InMemoryTourCatalogProvider implements TourCatalogProviderInterface
{
    /** @var list<TourCatalogItemDTO> */
    private array $tours;

    public function __construct()
    {
        $this->tours = [
            new TourCatalogItemDTO(
                id: 'tour-altai-01',
                title: 'Выходные на Алтае',
                description: 'Насыщенный маршрут по Чуйскому тракту с перевалами, гейзеровым озером и видом на Северо-Чуйский хребет.',
                basePrice: 25000,
                startCity: new City(1, 'Новосибирск'),
                endCity: new City(null, 'Горно-Алтайск'),
                includedServices: ['transfer', 'guide', 'meals', 'accommodation'],
                enRoutePickup: true,
                availableSeats: 6,
                onlinePayment: true,
                imageUrl: 'https://example.com/altai.jpg',
                routePolyline: [
                    new GeoPoint(55.0084, 82.9357),
                    new GeoPoint(53.3548, 83.7698),
                    new GeoPoint(51.9578, 85.9606),
                ],
            ),
            new TourCatalogItemDTO(
                id: 'tour-baikal-02',
                title: 'Лёд Байкала и Ольхон',
                description: 'Четырёхдневное путешествие по Малому Морю, мысу Хобой и ледовым гротам.',
                basePrice: 38000,
                startCity: new City(2, 'Иркутск'),
                endCity: new City(null, 'Хужир'),
                includedServices: ['flight', 'transfer', 'guide', 'accommodation'],
                enRoutePickup: false,
                availableSeats: 4,
                onlinePayment: true,
                imageUrl: 'https://example.com/baikal.jpg',
            ),
            new TourCatalogItemDTO(
                id: 'tour-sheregesh-03',
                title: 'Фрирайд-уикенд в Шерегеше',
                description: 'Трансфер из Новосибирска через Барнаул и Новокузнецк к подножию горы Зелёная.',
                basePrice: 14500,
                startCity: new City(1, 'Новосибирск'),
                endCity: new City(null, 'Шерегеш'),
                includedServices: ['transfer', 'accommodation'],
                enRoutePickup: true,
                availableSeats: 2,
                onlinePayment: false,
                imageUrl: 'https://example.com/sheregesh.jpg',
            ),
        ];
    }

    public function search(SearchToursQuery $query): array
    {
        $filtered = array_filter(
            $this->tours,
            static function (TourCatalogItemDTO $tour) use ($query): bool {
                if ($query->city !== null && trim($query->city) !== '') {
                    $needle = mb_strtolower(trim($query->city));
                    $matchesCity = str_contains(mb_strtolower($tour->startCity->getName()), $needle)
                        || str_contains(mb_strtolower($tour->endCity->getName()), $needle);
                    if (!$matchesCity) {
                        return false;
                    }
                }

                if ($query->enRoutePickup !== null && $tour->enRoutePickup !== $query->enRoutePickup) {
                    return false;
                }

                if ($query->onlinePayment !== null && $tour->onlinePayment !== $query->onlinePayment) {
                    return false;
                }

                if ($query->minSeats !== null && $tour->availableSeats < $query->minSeats) {
                    return false;
                }

                if ($query->services !== []) {
                    foreach ($query->services as $requiredService) {
                        if (!in_array($requiredService, $tour->includedServices, true)) {
                            return false;
                        }
                    }
                }

                return true;
            },
        );

        return array_values($filtered);
    }
}
