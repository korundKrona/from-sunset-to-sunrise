<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223140641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add constructor options, payment mode, tickets to trip_orders and passport/invite fields to participants';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE trip_orders
                ADD travelers_count INT NOT NULL DEFAULT 1,
                ADD days_count INT NOT NULL DEFAULT 1,
                ADD departure_date DATE DEFAULT NULL,
                ADD selected_options JSON DEFAULT NULL,
                ADD transfer_option JSON DEFAULT NULL,
                ADD flight_option JSON DEFAULT NULL,
                ADD accommodation_option JSON DEFAULT NULL,
                ADD payment_mode VARCHAR(16) NOT NULL DEFAULT 'full',
                ADD total_price NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
                ADD tickets JSON DEFAULT NULL
        SQL);

        $this->addSql("UPDATE trip_orders SET selected_options = JSON_ARRAY(), tickets = JSON_ARRAY() WHERE selected_options IS NULL");
        $this->addSql('ALTER TABLE trip_orders MODIFY selected_options JSON NOT NULL, MODIFY tickets JSON NOT NULL');

        $this->addSql(<<<'SQL'
            ALTER TABLE participants
                ADD user_id INT DEFAULT NULL,
                ADD passport_data VARCHAR(255) DEFAULT NULL,
                ADD invite_token VARCHAR(64) DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE participants
                DROP COLUMN user_id,
                DROP COLUMN passport_data,
                DROP COLUMN invite_token
        SQL);

        $this->addSql(<<<'SQL'
            ALTER TABLE trip_orders
                DROP COLUMN travelers_count,
                DROP COLUMN days_count,
                DROP COLUMN departure_date,
                DROP COLUMN selected_options,
                DROP COLUMN transfer_option,
                DROP COLUMN flight_option,
                DROP COLUMN accommodation_option,
                DROP COLUMN payment_mode,
                DROP COLUMN total_price,
                DROP COLUMN tickets
        SQL);
    }
}
