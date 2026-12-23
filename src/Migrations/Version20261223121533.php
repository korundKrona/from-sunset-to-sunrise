<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223121533 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create cities table and normalize tours.start_city to start_city_id (3NF)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE cities (
                id INT AUTO_INCREMENT NOT NULL,
                name VARCHAR(255) NOT NULL,
                UNIQUE INDEX UNIQ_CITIES_NAME (name),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);

        $this->addSql(<<<'SQL'
            INSERT IGNORE INTO cities (name)
            SELECT DISTINCT start_city FROM tours WHERE start_city IS NOT NULL AND start_city <> ''
        SQL);

        $this->addSql('ALTER TABLE tours ADD start_city_id INT DEFAULT NULL');

        $this->addSql(<<<'SQL'
            UPDATE tours t
            INNER JOIN cities c ON c.name = t.start_city
            SET t.start_city_id = c.id
        SQL);

        $this->addSql(<<<'SQL'
            ALTER TABLE tours
                DROP INDEX IDX_TOURS_START_CITY,
                DROP COLUMN start_city,
                MODIFY start_city_id INT NOT NULL,
                ADD INDEX IDX_TOURS_START_CITY_ID (start_city_id),
                ADD CONSTRAINT FK_TOURS_START_CITY FOREIGN KEY (start_city_id) REFERENCES cities (id) ON DELETE RESTRICT
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tours ADD start_city VARCHAR(255) DEFAULT NULL');

        $this->addSql(<<<'SQL'
            UPDATE tours t
            INNER JOIN cities c ON c.id = t.start_city_id
            SET t.start_city = c.name
        SQL);

        $this->addSql(<<<'SQL'
            ALTER TABLE tours
                DROP FOREIGN KEY FK_TOURS_START_CITY,
                DROP INDEX IDX_TOURS_START_CITY_ID,
                DROP COLUMN start_city_id,
                MODIFY start_city VARCHAR(255) NOT NULL,
                ADD INDEX IDX_TOURS_START_CITY (start_city)
        SQL);

        $this->addSql('DROP TABLE IF EXISTS cities');
    }
}
