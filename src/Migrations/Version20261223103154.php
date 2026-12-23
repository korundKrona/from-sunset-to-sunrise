<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223103154 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users, tours, pickup_points, trip_rooms, and participants tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE users (
                id INT AUTO_INCREMENT NOT NULL,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                role VARCHAR(32) NOT NULL DEFAULT 'user',
                UNIQUE INDEX UNIQ_USERS_EMAIL (email),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE tours (
                id INT AUTO_INCREMENT NOT NULL,
                operator_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                description LONGTEXT DEFAULT NULL,
                base_price NUMERIC(10, 2) NOT NULL,
                start_city VARCHAR(255) NOT NULL,
                end_city VARCHAR(255) NOT NULL,
                route_polyline JSON NOT NULL,
                included_services JSON NOT NULL,
                en_route_pickup TINYINT(1) NOT NULL DEFAULT 0,
                available_seats INT NOT NULL DEFAULT 0,
                online_payment TINYINT(1) NOT NULL DEFAULT 0,
                image_url VARCHAR(2048) DEFAULT NULL,
                INDEX IDX_TOURS_OPERATOR (operator_id),
                INDEX IDX_TOURS_START_CITY (start_city),
                INDEX IDX_TOURS_END_CITY (end_city),
                INDEX IDX_TOURS_FILTERS (en_route_pickup, online_payment, available_seats),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOURS_OPERATOR FOREIGN KEY (operator_id) REFERENCES users (id) ON DELETE RESTRICT
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE pickup_points (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                city_name VARCHAR(255) NOT NULL,
                lat NUMERIC(10, 7) NOT NULL,
                lng NUMERIC(10, 7) NOT NULL,
                price_modifier NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
                added_minutes INT NOT NULL DEFAULT 0,
                INDEX IDX_PICKUP_POINTS_TOUR (tour_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_PICKUP_POINTS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE trip_rooms (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                invite_code VARCHAR(64) NOT NULL,
                status VARCHAR(32) NOT NULL DEFAULT 'collecting_approvals',
                payment_deadline DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_TRIP_ROOMS_INVITE_CODE (invite_code),
                INDEX IDX_TRIP_ROOMS_TOUR (tour_id),
                INDEX IDX_TRIP_ROOMS_STATUS (status),
                PRIMARY KEY (id),
                CONSTRAINT FK_TRIP_ROOMS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE participants (
                id INT AUTO_INCREMENT NOT NULL,
                trip_room_id INT NOT NULL,
                pickup_point_id INT NOT NULL,
                name VARCHAR(255) NOT NULL,
                is_approved TINYINT(1) NOT NULL DEFAULT 0,
                is_paid TINYINT(1) NOT NULL DEFAULT 0,
                final_price NUMERIC(10, 2) NOT NULL,
                INDEX IDX_PARTICIPANTS_TRIP_ROOM (trip_room_id),
                INDEX IDX_PARTICIPANTS_PICKUP_POINT (pickup_point_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_PARTICIPANTS_TRIP_ROOM FOREIGN KEY (trip_room_id) REFERENCES trip_rooms (id) ON DELETE CASCADE,
                CONSTRAINT FK_PARTICIPANTS_PICKUP_POINT FOREIGN KEY (pickup_point_id) REFERENCES pickup_points (id) ON DELETE RESTRICT
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS participants');
        $this->addSql('DROP TABLE IF EXISTS trip_rooms');
        $this->addSql('DROP TABLE IF EXISTS pickup_points');
        $this->addSql('DROP TABLE IF EXISTS tours');
        $this->addSql('DROP TABLE IF EXISTS users');
    }
}
