# Tourism Backend Service

This repository contains the skeleton of a Symfony 8.2 backend service for trip planning and booking.

## Stack

- PHP 8.4+ (Docker image: `php:8.5-fpm-alpine`)
- Symfony 8.2 (`framework-bundle`, `http-client`, `messenger`, `serializer`, `validator`, `uid`, `console`)
- Doctrine ORM 3.8 and Doctrine Migrations 4.0
- MySQL 8.0 (`tourism_db`)
- Redis 7
- Nginx (`stable-alpine`)
- PHPUnit 13.5

## Architecture

The project uses a hexagonal architecture (Ports and Adapters) described in `docs/architecture.md`. Code under `src/` is split into three layers:

- `src/Application/Common/`: domain models, enums, value objects, DTOs, exceptions, inbound/outbound ports, and use cases.
- `src/Infrastructure/Common/`: data providers (`Doctrine`, `Http`, `InMemory`), external API clients, HTTP gateway, and persistence (`Doctrine`, `Redis`).
- `src/Presentation/Common/`: console commands and HTTP controllers (`Rest/` under `/api/v1`, `Webhook/` under `/webhooks`).

## Current State

The repository is at an initial scaffolding stage (3 commits).

Implemented files in `src/`:

- `src/Kernel.php`
- `src/Presentation/Common/Http/Rest/HealthCheckController.php` (`GET /api/v1/health`)
- `src/Infrastructure/Common/Gateway/Contract/ApiGatewayInterface.php`
- `src/Infrastructure/Common/Gateway/Exception/GatewayException.php`
- `src/Infrastructure/Common/Gateway/Http/SymfonyHttpGateway.php`

Root helper scripts:

- `generate_gateway.sh`: scaffolds the shared HTTP gateway in `src/Infrastructure/Common/Gateway/`.
- `add_api.sh`: generates an outbound port in `src/Application/Common/Port/Outbound/` and an API client in `src/Infrastructure/Common/ExternalApi/`.

Other directories under `Application/`, `Infrastructure/`, `Presentation/`, `Migrations/`, and `tests/` are empty skeletons.

## Known Issues and Gaps

1. **No tests:**
   - `tests/` contains only `tests/bootstrap.php`.
2. **PHP version requirement:**
   - `composer.json` requires PHP `>= 8.4`. Run `bin/console` and `bin/phpunit` inside the `php` Docker container if the host has an older PHP version.

## Running with Docker

Start the containers:

```bash
docker compose up -d --build
```

Default exposed ports (configurable via `.env`):

- Nginx: `18000` -> `80`
- MySQL: `13306` -> `3306`
- Redis: `16379` -> `6379`

Health check endpoint:

```text
GET http://localhost:18000/api/v1/health
```

Run Symfony console and tests inside the `php` container:

```bash
docker compose exec php php bin/console lint:container
docker compose exec php php bin/phpunit
```
