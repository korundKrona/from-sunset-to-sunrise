<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\TourManagement\UseCase;

use App\Application\TourManagement\DTO\CreatePickupPointDTO;
use App\Application\TourManagement\DTO\CreateTourCommand;
use App\Application\Common\DTO\GeoPointDTO;
use App\Application\Common\Domain\Enum\UserRole;
use App\Application\TourManagement\Domain\Model\PickupPoint;
use App\Application\TourManagement\Domain\Model\Tour;
use App\Application\Common\Domain\Model\User;
use App\Application\TourManagement\Exception\InvalidTourDataException;
use App\Application\TourManagement\Exception\TourCreationForbiddenException;
use App\Application\Common\Exception\UserNotFoundException;
use App\Application\TourManagement\Port\Outbound\TourRepositoryInterface;
use App\Application\Common\Port\Outbound\UserRepositoryInterface;
use App\Application\TourManagement\UseCase\CreateTourUseCase;
use PHPUnit\Framework\TestCase;

final class CreateTourUseCaseTest extends TestCase
{
    public function testTourOperatorCanCreateTour(): void
    {
        $operator = new User(10, 'Altai Tours', 'operator@example.com', UserRole::TOUR_OPERATOR);
        $useCase = $this->createUseCase([$operator]);

        $command = new CreateTourCommand(
            operatorId: 10,
            title: 'Chuya Tract Adventure',
            description: 'Three-day road trip through Altai mountains.',
            basePrice: 15000.0,
            startCity: 'Novosibirsk',
            endCity: 'Kosh-Agach',
            routePolyline: [
                new GeoPointDTO(55.0084, 82.9357),
                new GeoPointDTO(51.9578, 85.9606),
            ],
            pickupPoints: [
                new CreatePickupPointDTO('Barnaul', 53.3548, 83.7698, -1500.0, 20),
                new CreatePickupPointDTO('Biysk', 52.5394, 85.2072, -2500.0, 10),
            ],
        );

        $result = $useCase->execute($command);

        self::assertSame(1, $result->id);
        self::assertSame(10, $result->operatorId);
        self::assertSame('Chuya Tract Adventure', $result->title);
        self::assertSame(15000.0, $result->basePrice);
        self::assertSame('Novosibirsk', $result->startCity->name);
        self::assertSame('Kosh-Agach', $result->endCity->name);
        self::assertCount(2, $result->routePolyline);
        self::assertCount(2, $result->pickupPoints);
        self::assertSame(1, $result->pickupPoints[0]->id);
        self::assertSame('Barnaul', $result->pickupPoints[0]->cityName);
        self::assertSame(-1500.0, $result->pickupPoints[0]->priceModifier);
        self::assertSame(20, $result->pickupPoints[0]->addedMinutes);
    }

    public function testRegularUserCannotCreateTour(): void
    {
        $regularUser = new User(20, 'Ivan', 'ivan@example.com', UserRole::USER);
        $useCase = $this->createUseCase([$regularUser]);

        $this->expectException(TourCreationForbiddenException::class);

        $useCase->execute(new CreateTourCommand(
            operatorId: 20,
            title: 'Unauthorized Tour',
            description: null,
            basePrice: 5000.0,
            startCity: 'Moscow',
            endCity: 'Tula',
        ));
    }

    public function testUnknownUserThrowsUserNotFoundException(): void
    {
        $useCase = $this->createUseCase([]);

        $this->expectException(UserNotFoundException::class);

        $useCase->execute(new CreateTourCommand(
            operatorId: 999,
            title: 'Ghost Tour',
            description: null,
            basePrice: 5000.0,
            startCity: 'Moscow',
            endCity: 'Tula',
        ));
    }

    public function testInvalidCoordinatesThrowInvalidTourDataException(): void
    {
        $operator = new User(10, 'Altai Tours', 'operator@example.com', UserRole::TOUR_OPERATOR);
        $useCase = $this->createUseCase([$operator]);

        $this->expectException(InvalidTourDataException::class);

        $useCase->execute(new CreateTourCommand(
            operatorId: 10,
            title: 'Invalid Route Tour',
            description: null,
            basePrice: 5000.0,
            startCity: 'Novosibirsk',
            endCity: 'Barnaul',
            routePolyline: [new GeoPointDTO(95.0, 82.0)],
        ));
    }

    /**
     * @param list<User> $users
     */
    private function createUseCase(array $users): CreateTourUseCase
    {
        $usersById = [];
        foreach ($users as $user) {
            if ($user->getId() !== null) {
                $usersById[$user->getId()] = $user;
            }
        }

        $userRepository = new class ($usersById) implements UserRepositoryInterface {
            /** @param array<int, User> $usersById */
            public function __construct(private array $usersById)
            {
            }

            public function findById(int $id): ?User
            {
                return $this->usersById[$id] ?? null;
            }

            public function findAll(): array
            {
                return array_values($this->usersById);
            }
        };

        $tourRepository = new class () implements TourRepositoryInterface {
            private int $nextTourId = 1;
            private int $nextPickupId = 1;

            public function findById(int $id): ?Tour
            {
                return null;
            }

            public function addPickupPoint(int $tourId, PickupPoint $pickupPoint): PickupPoint
            {
                return $pickupPoint;
            }

            public function save(Tour $tour): Tour
            {
                $pickupPoints = array_map(
                    fn (PickupPoint $point): PickupPoint => new PickupPoint(
                        id: $point->getId() ?? $this->nextPickupId++,
                        cityName: $point->getCityName(),
                        coordinates: $point->getCoordinates(),
                        priceModifier: $point->getPriceModifier(),
                        addedMinutes: $point->getAddedMinutes(),
                    ),
                    $tour->getPickupPoints(),
                );

                return new Tour(
                    id: $tour->getId() ?? $this->nextTourId++,
                    operatorId: $tour->getOperatorId(),
                    title: $tour->getTitle(),
                    description: $tour->getDescription(),
                    basePrice: $tour->getBasePrice(),
                    startCity: $tour->getStartCity(),
                    endCity: $tour->getEndCity(),
                    routePolyline: $tour->getRoutePolyline(),
                    pickupPoints: $pickupPoints,
                );
            }
        };

        return new CreateTourUseCase($userRepository, $tourRepository);
    }
}
