<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223132931 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add tour detail columns and tour_included_services, tour_days, tour_activities, tour_packing_items, tour_reviews tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE tours
                ADD short_description VARCHAR(500) DEFAULT NULL,
                ADD gallery_urls JSON DEFAULT NULL,
                ADD booking_mechanics VARCHAR(32) NOT NULL DEFAULT 'instant',
                ADD offer_type VARCHAR(32) NOT NULL DEFAULT 'OPEN_TICKET',
                ADD booked_participants INT NOT NULL DEFAULT 0,
                ADD min_participants INT NOT NULL DEFAULT 1,
                ADD tour_status VARCHAR(32) NOT NULL DEFAULT 'collecting',
                ADD duration_text VARCHAR(255) DEFAULT NULL,
                ADD terms LONGTEXT DEFAULT NULL,
                ADD weather_notice TEXT DEFAULT NULL,
                ADD rating NUMERIC(3, 2) NOT NULL DEFAULT 0.00,
                ADD reviews_count INT NOT NULL DEFAULT 0
        SQL);

        $this->addSql("UPDATE tours SET gallery_urls = JSON_ARRAY() WHERE gallery_urls IS NULL");
        $this->addSql('ALTER TABLE tours MODIFY gallery_urls JSON NOT NULL');

        $this->addSql(<<<'SQL'
            CREATE TABLE tour_included_services (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                code VARCHAR(64) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT DEFAULT NULL,
                INDEX IDX_TOUR_INCLUDED_SERVICES_TOUR (tour_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOUR_INCLUDED_SERVICES_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE tour_days (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                day_number INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                departure_time VARCHAR(16) DEFAULT NULL,
                arrival_location VARCHAR(255) DEFAULT NULL,
                arrival_time VARCHAR(16) DEFAULT NULL,
                city_pickup_status VARCHAR(32) NOT NULL DEFAULT 'included',
                city_pickup_price NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
                INDEX IDX_TOUR_DAYS_TOUR (tour_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOUR_DAYS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE tour_activities (
                id INT AUTO_INCREMENT NOT NULL,
                tour_day_id INT NOT NULL,
                start_time VARCHAR(16) NOT NULL,
                end_time VARCHAR(16) DEFAULT NULL,
                type VARCHAR(32) NOT NULL,
                title VARCHAR(255) NOT NULL,
                location VARCHAR(255) DEFAULT NULL,
                description LONGTEXT DEFAULT NULL,
                payment_status VARCHAR(32) NOT NULL DEFAULT 'included',
                price NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
                INDEX IDX_TOUR_ACTIVITIES_DAY (tour_day_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOUR_ACTIVITIES_DAY FOREIGN KEY (tour_day_id) REFERENCES tour_days (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE tour_packing_items (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                category VARCHAR(32) NOT NULL,
                title VARCHAR(255) NOT NULL,
                status VARCHAR(32) NOT NULL,
                season_note VARCHAR(500) DEFAULT NULL,
                INDEX IDX_TOUR_PACKING_ITEMS_TOUR (tour_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOUR_PACKING_ITEMS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            CREATE TABLE tour_reviews (
                id INT AUTO_INCREMENT NOT NULL,
                tour_id INT NOT NULL,
                author_name VARCHAR(255) NOT NULL,
                author_avatar VARCHAR(2048) DEFAULT NULL,
                rating INT NOT NULL,
                created_at DATETIME NOT NULL,
                text LONGTEXT NOT NULL,
                photos JSON NOT NULL,
                is_verified TINYINT(1) NOT NULL DEFAULT 0,
                operator_reply LONGTEXT DEFAULT NULL,
                INDEX IDX_TOUR_REVIEWS_TOUR (tour_id),
                PRIMARY KEY (id),
                CONSTRAINT FK_TOUR_REVIEWS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS tour_reviews');
        $this->addSql('DROP TABLE IF EXISTS tour_packing_items');
        $this->addSql('DROP TABLE IF EXISTS tour_activities');
        $this->addSql('DROP TABLE IF EXISTS tour_days');
        $this->addSql('DROP TABLE IF EXISTS tour_included_services');

        $this->addSql(<<<'SQL'
            ALTER TABLE tours
                DROP COLUMN short_description,
                DROP COLUMN gallery_urls,
                DROP COLUMN booking_mechanics,
                DROP COLUMN offer_type,
                DROP COLUMN booked_participants,
                DROP COLUMN min_participants,
                DROP COLUMN tour_status,
                DROP COLUMN duration_text,
                DROP COLUMN terms,
                DROP COLUMN weather_notice,
                DROP COLUMN rating,
                DROP COLUMN reviews_count
        SQL);
    }
}
