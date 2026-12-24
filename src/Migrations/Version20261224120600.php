<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261224120600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Seed additional tours (id 4..10) with pickup points, days, activities, services and packing items';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `cities` VALUES (1,'Иркутск'),(2,'Новосибирск')
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `users` VALUES (1,'Altai Travel','operator@example.com','tour_operator'),(2,'Ivan Petrov','user@example.com','user')
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `tours` VALUES (4,1,'Ольхон на рассвете','Маршрут по Байкалу с выездом из Иркутска',32000.00,'Хужир','[{\"lat\": 52.2869, \"lng\": 104.305}, {\"lat\": 53.1945, \"lng\": 107.3459}]','[\"transfer\", \"guide\", \"accommodation\"]',1,8,1,'/images/tour-1.jpg',1,NULL,'[]','instant','OPEN_TICKET',0,1,'collecting',NULL,NULL,NULL,0.00,0,'[]'),(5,1,'Ольхон на рассвете','Маршрут по Байкалу с выездом из Иркутска',32000.00,'Хужир','[{\"lat\": 52.2869, \"lng\": 104.305}, {\"lat\": 53.1945, \"lng\": 107.3459}]','[\"transfer\", \"guide\", \"accommodation\"]',1,8,1,'/images/tour-1.jpg',1,NULL,'[]','instant','OPEN_TICKET',0,1,'collecting',NULL,NULL,NULL,0.00,0,'[]'),(6,1,'Ольхон на рассвете','Маршрут по Байкалу с выездом из Иркутска',32000.00,'Хужир','[{\"lat\": 52.2869, \"lng\": 104.305}, {\"lat\": 53.1945, \"lng\": 107.3459}]','[\"transfer\", \"guide\", \"accommodation\"]',1,8,1,'/images/tour-1.jpg',1,NULL,'[]','instant','OPEN_TICKET',0,1,'collecting',NULL,NULL,NULL,0.00,0,'[]'),(7,1,'Большой Алтай (обновлён)','Обновлённое описание',31000.00,'Кош-Агач','[]','[]',1,5,1,NULL,2,NULL,'[]','instant','OPEN_TICKET',0,1,'collecting',NULL,NULL,NULL,0.00,0,'[]'),(8,1,'Выходные на Алтае: Чуйский тракт','Насыщенный маршрут по Чуйскому тракту: Семинский перевал, Чике-Таман, слияние Чуи и Катуни, Гейзеровое озеро и панорама Северо-Чуйского хребта.',25000.00,'Горно-Алтайск','[{\"lat\": 55.0084, \"lng\": 82.9357}, {\"lat\": 53.3548, \"lng\": 83.7698}, {\"lat\": 52.5394, \"lng\": 85.2072}, {\"lat\": 51.9578, \"lng\": 85.9606}, {\"lat\": 50.2783, \"lng\": 87.6512}]','[\"transfer\", \"guide\", \"meals\", \"accommodation\"]',1,6,1,'/images/tour-1.jpg',2,'Трёхдневный автотур по самым живописным перевалам и озёрам Горного Алтая.','[\"/images/tour-1.jpg\", \"/images/tour-2.jpg\", \"/images/tour-3.jpg\"]','scheduled','TIMESLOT',4,6,'collecting','3 дня / 2 ночи','Предоплата 30% после подтверждения группы. Бесплатная отмена за 7 дней до выезда.','На перевалах возможен сильный ветер и понижение температуры до +5 °C даже летом.',4.90,23,'[]'),(9,1,'Путишествие!',NULL,25000.00,'Горно-Алтайск','[{\"lat\": 55.0, \"lng\": 82.9}]','[\"transfer\", \"guide\"]',1,6,1,'/images/tour-1.jpg',2,NULL,'[]','scheduled','TIMESLOT',0,4,'collecting','3 дня / 2 ночи',NULL,NULL,0.00,0,'[]'),(10,1,'Выходные в ТУТУ',NULL,25000.00,'Горно-Алтайск','[{\"lat\": 55.182675, \"lng\": 84.404385}]','[\"transfer\", \"guide\"]',1,6,1,'/images/tour-1.jpg',2,NULL,'[]','scheduled','TIMESLOT',0,4,'collecting','3 дня / 2 ночи',NULL,NULL,0.00,0,'[{\"code\": \"meals\", \"price\": 3500.0, \"title\": \"Питание (завтраки и ужины)\"}, {\"code\": \"hot_tub\", \"price\": 2500.0, \"title\": \"Сибирский банный чан\"}, {\"code\": \"snowmobile\", \"price\": 5500.0, \"title\": \"Снегоходная прогулка\"}, {\"code\": \"guide\", \"price\": 4000.0, \"title\": \"Персональный гид\"}, {\"code\": \"lol\", \"price\": 1500.0, \"title\": \"Заказать клоуна\"}]')
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `pickup_points` VALUES (4,4,'Баяндай',53.0658000,105.5136000,-1000.00,15),(5,5,'Баяндай',53.0658000,105.5136000,-1000.00,15),(6,6,'Баяндай',53.0658000,105.5136000,-1000.00,15),(7,8,'Барнаул',53.3548000,83.7698000,-1500.00,20),(8,8,'Бийск',52.5394000,85.2072000,-2500.00,10),(9,9,'Ижевск',53.3500000,83.7600000,0.00,15),(15,10,'ааып',55.1826750,84.4043850,0.00,15)
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `tour_included_services` VALUES (3,8,'transfer','Трансфер на микроавтобусе','Комфортабельный Mercedes Sprinter туда и обратно'),(4,8,'guide','Сопровождение гида','Местный проводник на всём маршруте'),(5,8,'meals','Завтраки и ужины','Домашняя кухня на турбазе'),(6,8,'accommodation','Проживание 2 ночи','Двухместные домики с удобствами'),(7,9,'transfer','Трансфер на микроавтобусе','Туда и обратно'),(8,9,'guide','Сопровождение гида','Опытный проводник'),(17,10,'transfer','Трансфер на микроавтобусе','Туда и обратно'),(18,10,'guide','Сопровождение гида','Опытный проводник')
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `tour_days` VALUES (2,8,1,'Выезд и Семинский перевал','07:00','Село Акташ','19:30','included',0.00),(3,8,2,'Гейзеровое озеро и Алтайский Марс','08:30','Турбаза в Акташе','18:30','unavailable',0.00),(4,9,1,'Выезд и обзорные площадки','07:00','База отдыха','19:00','included',0.00),(5,10,1,'Выезд и обзорные площадки','07:00','База отдыха','19:00','included',0.00)
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `tour_packing_items` VALUES (2,8,'documents','Паспорт и полис ОМС','required',NULL),(3,8,'clothing','Ветровка или лёгкая пуховка','seasonal','Вечером и на перевалах бывает ветрено'),(4,8,'footwear','Треккинговые кроссовки','required','Подошва с протектором для каменистых троп'),(5,8,'equipment','Пауэрбанк и фонарик','included','Зарядка в микроавтобусе доступна'),(6,8,'personal','Солнцезащитный крем SPF 50','required','В горах активное солнце'),(7,9,'equipment','Паспорт и полис ОМС','required','ЛОЛ'),(8,9,'footwear','Ветровка','seasonal','На перевалах прохладно'),(9,10,'documents','Паспорт и полис ОМС','required',''),(10,10,'clothing','Ветровка','seasonal','На перевалах прохладно')
SQL);

        $this->addSql(<<<'SQL'
INSERT IGNORE INTO `tour_activities` VALUES (3,2,'07:00','11:30','transfer','Переезд до Бийска с посадкой по пути','Чуйский тракт (Р-256)','Остановки в Барнауле и Бийске для попутной посадки','included',0.00),(4,2,'12:30','13:30','lunch','Обед в Сростках','Кафе у дороги','Пироги и горячие блюда','self_paid',0.00),(5,2,'16:00','17:00','activity','Прогулка на Семинском перевале','Семинский перевал (1717 м)','Фотопауза, сувенирный рынок и кедровый лес','included',0.00),(6,3,'09:00','10:30','activity','Гейзеровое озеро','Озеро Гейзерное','Экотропа к термальному озеру с бирюзовыми узорами','surcharge',200.00),(7,3,'15:00','17:30','free_time','Свободное время на Марсе-1','Урочище Кызыл-Чин','Прогулка по разноцветным склонам и фотосессия','included',0.00),(8,4,'07:00','11:30','transfer','Выезд по маршруту','Трасса','Посадка участников по пути','included',0.00),(9,5,'07:00','11:30','transfer','Выезд по маршруту','Трасса','Посадка участников по пути','included',0.00)
SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DELETE FROM `tour_activities` WHERE id IN (3, 4, 5, 6, 7, 8, 9)');
        $this->addSql('DELETE FROM `tour_packing_items` WHERE id IN (2, 3, 4, 5, 6, 7, 8, 9, 10)');
        $this->addSql('DELETE FROM `tour_days` WHERE id IN (2, 3, 4, 5)');
        $this->addSql('DELETE FROM `tour_included_services` WHERE id IN (3, 4, 5, 6, 7, 8, 17, 18)');
        $this->addSql('DELETE FROM `pickup_points` WHERE id IN (4, 5, 6, 7, 8, 9, 15)');
        $this->addSql('DELETE FROM `tours` WHERE id IN (4, 5, 6, 7, 8, 9, 10)');
    }
}
