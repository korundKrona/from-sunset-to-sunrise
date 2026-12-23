<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223122924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename trip_rooms to trip_orders and participants.trip_room_id to trip_order_id';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE participants DROP FOREIGN KEY FK_PARTICIPANTS_TRIP_ROOM, DROP INDEX IDX_PARTICIPANTS_TRIP_ROOM');
        $this->addSql('ALTER TABLE participants CHANGE trip_room_id trip_order_id INT NOT NULL');
        $this->addSql('ALTER TABLE trip_rooms DROP FOREIGN KEY FK_TRIP_ROOMS_TOUR, DROP INDEX IDX_TRIP_ROOMS_TOUR, DROP INDEX IDX_TRIP_ROOMS_STATUS, DROP INDEX UNIQ_TRIP_ROOMS_INVITE_CODE');
        $this->addSql('RENAME TABLE trip_rooms TO trip_orders');
        $this->addSql('ALTER TABLE trip_orders ADD UNIQUE INDEX UNIQ_TRIP_ORDERS_INVITE_CODE (invite_code), ADD INDEX IDX_TRIP_ORDERS_TOUR (tour_id), ADD INDEX IDX_TRIP_ORDERS_STATUS (status), ADD CONSTRAINT FK_TRIP_ORDERS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participants ADD INDEX IDX_PARTICIPANTS_TRIP_ORDER (trip_order_id), ADD CONSTRAINT FK_PARTICIPANTS_TRIP_ORDER FOREIGN KEY (trip_order_id) REFERENCES trip_orders (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE participants DROP FOREIGN KEY FK_PARTICIPANTS_TRIP_ORDER, DROP INDEX IDX_PARTICIPANTS_TRIP_ORDER');
        $this->addSql('ALTER TABLE participants CHANGE trip_order_id trip_room_id INT NOT NULL');
        $this->addSql('ALTER TABLE trip_orders DROP FOREIGN KEY FK_TRIP_ORDERS_TOUR, DROP INDEX IDX_TRIP_ORDERS_TOUR, DROP INDEX IDX_TRIP_ORDERS_STATUS, DROP INDEX UNIQ_TRIP_ORDERS_INVITE_CODE');
        $this->addSql('RENAME TABLE trip_orders TO trip_rooms');
        $this->addSql('ALTER TABLE trip_rooms ADD UNIQUE INDEX UNIQ_TRIP_ROOMS_INVITE_CODE (invite_code), ADD INDEX IDX_TRIP_ROOMS_TOUR (tour_id), ADD INDEX IDX_TRIP_ROOMS_STATUS (status), ADD CONSTRAINT FK_TRIP_ROOMS_TOUR FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participants ADD INDEX IDX_PARTICIPANTS_TRIP_ROOM (trip_room_id), ADD CONSTRAINT FK_PARTICIPANTS_TRIP_ROOM FOREIGN KEY (trip_room_id) REFERENCES trip_rooms (id) ON DELETE CASCADE');
    }
}
