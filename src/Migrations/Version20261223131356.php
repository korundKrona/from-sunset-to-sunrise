<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223131356 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow nullable pickup_point_id in participants when organizer creates a trip order';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE participants DROP FOREIGN KEY FK_PARTICIPANTS_PICKUP_POINT');
        $this->addSql('ALTER TABLE participants MODIFY pickup_point_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE participants ADD CONSTRAINT FK_PARTICIPANTS_PICKUP_POINT FOREIGN KEY (pickup_point_id) REFERENCES pickup_points (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE participants DROP FOREIGN KEY FK_PARTICIPANTS_PICKUP_POINT');
        $this->addSql('ALTER TABLE participants MODIFY pickup_point_id INT NOT NULL');
        $this->addSql('ALTER TABLE participants ADD CONSTRAINT FK_PARTICIPANTS_PICKUP_POINT FOREIGN KEY (pickup_point_id) REFERENCES pickup_points (id) ON DELETE RESTRICT');
    }
}
