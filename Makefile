export HOST_UID := $(shell id -u)
export HOST_GID := $(shell id -g)

.PHONY: up build down restart ps logs php composer migrate seed

up:
	docker compose up -d --build

build:
	docker compose build

down:
	docker compose down

restart:
	docker compose restart

ps:
	docker compose ps

logs:
	docker compose logs -f

php:
	docker compose exec php sh

migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

seed:
	docker compose exec php php bin/console app:seed-tours
