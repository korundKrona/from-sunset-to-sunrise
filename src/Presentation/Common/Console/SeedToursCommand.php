<?php

declare(strict_types=1);

namespace App\Presentation\Common\Console;

use App\Application\Common\Domain\Enum\UserRole;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\CityEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\PickupPointEntity;
use App\Infrastructure\TourManagement\Persistence\Doctrine\Entity\TourEntity;
use App\Infrastructure\Common\Persistence\Doctrine\Entity\UserEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed-tours', description: 'Seed initial users and tours into the database')]
final class SeedToursCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $existingTours = $this->entityManager->getRepository(TourEntity::class)->count([]);
        if ($existingTours > 0) {
            $output->writeln('Tours already exist in the database. Skipping seed.');

            return Command::SUCCESS;
        }

        $operator = $this->entityManager->getRepository(UserEntity::class)->findOneBy(['email' => 'operator@example.com']);
        if ($operator === null) {
            $operator = new UserEntity('Altai Travel', 'operator@example.com', UserRole::TOUR_OPERATOR);
            $this->entityManager->persist($operator);
        }

        $regularUser = $this->entityManager->getRepository(UserEntity::class)->findOneBy(['email' => 'user@example.com']);
        if ($regularUser === null) {
            $regularUser = new UserEntity('Ivan Petrov', 'user@example.com', UserRole::USER);
            $this->entityManager->persist($regularUser);
        }

        $novosibirsk = $this->findOrCreateCity('Новосибирск');
        $irkutsk = $this->findOrCreateCity('Иркутск');

        $altaiTour = new TourEntity(
            operator: $operator,
            title: 'Выходные на Алтае',
            description: 'Насыщенный маршрут по Чуйскому тракту с перевалами, гейзеровым озером и видом на Северо-Чуйский хребет.',
            basePrice: 25000.0,
            startCity: $novosibirsk,
            endCity: 'Горно-Алтайск',
            routePolyline: [
                ['lat' => 55.0084, 'lng' => 82.9357],
                ['lat' => 53.3548, 'lng' => 83.7698],
                ['lat' => 51.9578, 'lng' => 85.9606],
            ],
            includedServices: ['transfer', 'guide', 'meals', 'accommodation'],
            enRoutePickup: true,
            availableSeats: 6,
            onlinePayment: true,
            imageUrl: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
        );
        $altaiTour->addPickupPoint(new PickupPointEntity($altaiTour, 'Барнаул', 53.3548, 83.7698, -1500.0, 20));
        $altaiTour->addPickupPoint(new PickupPointEntity($altaiTour, 'Бийск', 52.5394, 85.2072, -2500.0, 10));
        $this->entityManager->persist($altaiTour);

        $baikalTour = new TourEntity(
            operator: $operator,
            title: 'Лёд Байкала и Ольхон',
            description: 'Четырёхдневное путешествие по Малому Морю, мысу Хобой и ледовым гротам.',
            basePrice: 38000.0,
            startCity: $irkutsk,
            endCity: 'Хужир',
            routePolyline: [
                ['lat' => 52.2869, 'lng' => 104.3050],
                ['lat' => 53.1945, 'lng' => 107.3459],
            ],
            includedServices: ['flight', 'transfer', 'guide', 'accommodation'],
            enRoutePickup: false,
            availableSeats: 4,
            onlinePayment: true,
            imageUrl: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
        );
        $this->entityManager->persist($baikalTour);

        $sheregeshTour = new TourEntity(
            operator: $operator,
            title: 'Фрирайд-уикенд в Шерегеше',
            description: 'Трансфер из Новосибирска через Барнаул и Новокузнецк к подножию горы Зелёная.',
            basePrice: 14500.0,
            startCity: $novosibirsk,
            endCity: 'Шерегеш',
            routePolyline: [
                ['lat' => 55.0084, 'lng' => 82.9357],
                ['lat' => 53.7575, 'lng' => 87.1360],
                ['lat' => 52.9203, 'lng' => 87.9866],
            ],
            includedServices: ['transfer', 'accommodation'],
            enRoutePickup: true,
            availableSeats: 2,
            onlinePayment: false,
            imageUrl: 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
        );
        $sheregeshTour->addPickupPoint(new PickupPointEntity($sheregeshTour, 'Новокузнецк', 53.7575, 87.1360, -2000.0, 15));
        $this->entityManager->persist($sheregeshTour);

        $this->entityManager->flush();

        $output->writeln('Seeded users and 3 tours.');

        return Command::SUCCESS;
    }

    private function findOrCreateCity(string $name): CityEntity
    {
        $city = $this->entityManager->getRepository(CityEntity::class)->findOneBy(['name' => $name]);
        if ($city === null) {
            $city = new CityEntity($name);
            $this->entityManager->persist($city);
        }

        return $city;
    }
}
