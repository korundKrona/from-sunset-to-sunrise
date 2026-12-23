<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223143828 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add extra_options JSON column to tours for operator-configured wizard options';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tours ADD extra_options JSON DEFAULT NULL');
        $this->addSql("UPDATE tours SET extra_options = JSON_ARRAY() WHERE extra_options IS NULL");
        $this->addSql('ALTER TABLE tours MODIFY extra_options JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tours DROP COLUMN extra_options');
    }
}
