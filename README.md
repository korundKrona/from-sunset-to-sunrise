# От заказа до рассвета (From Order to Sunrise)

Веб-сервис поиска, конструирования и совместного группового бронирования туров с поддержкой попутной посадки (En-route Pickup), сплит-оплаты и кабинета туроператора.

## Основные возможности

* **Каталог туров и поиск**: фильтрация по городу отправления/назначения, датам, составу группы, радиусу, попутной посадке и онлайн-оплате; отображение списком и на интерактивной Яндекс Карте с кластеризацией.
* **Карточка тура**: галерея, программа по дням с активностями, список вещей («Что взять с собой») с печатью и отзывы с пагинацией.
* **Конструктор поездки и групповой заказ (`TripOrder`)**: настройка опций тура, выбор трансфера (включая добавление нового города на Яндекс Карте в маршрут тура), авиа, проживания, добавление участников (зарегистрированных, по паспорту или по сплит-ссылке), временное бронирование, полная или сплит-оплата и выпуск билетов.
* **Кабинет туроператора**: создание и редактирование туров со всеми настройками, опциями конструктора, точками посадки и программой по дням.

## Документация

* [Продуктовая документация к MVP (сценарии, процесс бронирования, структура экранов)](docs/mvp-product-doc.md)
* [Презентация проекта (PPTX, 6 слайдов для защиты)](docs/ot-zakaza-do-rassveta-pitch.pptx)
* [Архитектура бэкенда (Hexagonal Architecture, контексты, DTO, обработка ошибок)](docs/architecture.md)
* [Технологический стек проекта](docs/tech-stack.md)
* Swagger UI (после запуска): `http://localhost:18001/api/doc` (OpenAPI JSON: `http://localhost:18001/api/doc.json`)

## Быстрый старт (Docker)

Запуск всего стека (Nginx, PHP, Frontend, MySQL, Redis):

```bash
docker compose up -d --build
```

Применение миграций и загрузка тестовых пользователей и туров:

```bash
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec php php bin/console app:seed-tours
```

Доступные адреса (порты настраиваются через `.env`):

* Приложение (Frontend + API через единый Nginx): `http://localhost:18001/`
* Отдельный порт контейнера Frontend: `http://localhost:15173/`
* Swagger UI: `http://localhost:18001/api/doc`
* MySQL: `127.0.0.1:13306` (`tourism_db`)
* Redis: `127.0.0.1:15379`

## Проверка и тесты

```bash
docker compose exec php php bin/console lint:container
docker compose exec php php bin/console doctrine:schema:validate --skip-sync
docker compose exec php php bin/phpunit
```
