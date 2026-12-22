#!/usr/bin/env bash
set -e

if [ ! -d "src/Infrastructure" ]; then
    echo "❌ Запусти скрипт из корня проекта (где находится папка src/)."
    exit 1
fi

echo "🧹 1. Убираем лишние папки-обёртки из src/Infrastructure/Common/Gateway/ (если остались)..."
if [ -d "src/Infrastructure/Common/Gateway" ]; then
    find src/Infrastructure/Common/Gateway -mindepth 1 -maxdepth 1 -type d \
        ! -name 'Contract' ! -name 'Exception' ! -name 'Http' \
        -exec rm -rf {} +
fi

echo "🏗️ 2. Создаем чистую структуру..."
mkdir -p src/Infrastructure/Common/Gateway/Contract
mkdir -p src/Infrastructure/Common/Gateway/Exception
mkdir -p src/Infrastructure/Common/Gateway/Http
mkdir -p src/Infrastructure/ExternalApi

echo "🔌 3. Создаем общий транспорт (ApiGatewayInterface, GatewayException, SymfonyHttpGateway)..."
cat << 'EOF' > src/Infrastructure/Common/Gateway/Exception/GatewayException.php
<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Gateway\Exception;

use RuntimeException;

final class GatewayException extends RuntimeException
{
}
EOF

cat << 'EOF' > src/Infrastructure/Common/Gateway/Contract/ApiGatewayInterface.php
<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Gateway\Contract;

interface ApiGatewayInterface
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $query = [], array$headers = []): array;

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    public function post(string $endpoint, array $payload = [], array$headers = []): array;

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    public function put(string $endpoint, array $payload = [], array$headers = []): array;

    /**
     * @param array<string, string> $headers
     */
    public function delete(string $endpoint, array$headers = []): void;
}
EOF

cat << 'EOF' > src/Infrastructure/Common/Gateway/Http/SymfonyHttpGateway.php
<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Gateway\Http;

use App\Infrastructure\Common\Gateway\Contract\ApiGatewayInterface;
use App\Infrastructure\Common\Gateway\Exception\GatewayException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class SymfonyHttpGateway implements ApiGatewayInterface
{
    private HttpClientInterface $scopedClient;

    /**
     * @param array<string, string> $defaultHeaders
     */
    public function __construct(
        HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
        string $baseUrl,
        ?string $bearerToken = null,
        array $defaultHeaders = [],
        float $timeout = 10.0,
        private readonly string $serviceName = 'external_api',
    ) {
        $headers = array_merge([ 'Accept' => 'application/json', 'Content-Type' => 'application/json', ],$defaultHeaders);

        if ($bearerToken !== null &&$bearerToken !== '') {
            $headers['Authorization'] = 'Bearer ' .$bearerToken;
        }

        $this->scopedClient =$httpClient->withOptions([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'headers' => $headers,
            'timeout' => $timeout,
        ]);
    }

    public function get(string $endpoint, array $query = [], array$headers = []): array
    {
        return $this->request('GET',$endpoint, [
            'query' => $query,
            'headers' => $headers,
        ]);
    }

    public function post(string $endpoint, array $payload = [], array$headers = []): array
    {
        return $this->request('POST',$endpoint, [
            'json' => $payload,
            'headers' => $headers,
        ]);
    }

    public function put(string $endpoint, array $payload = [], array$headers = []): array
    {
        return $this->request('PUT',$endpoint, [
            'json' => $payload,
            'headers' => $headers,
        ]);
    }

    public function delete(string $endpoint, array$headers = []): void
    {
        $this->request('DELETE',$endpoint, [
            'headers' => $headers,
        ]);
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    private function request(string $method, string $endpoint, array$options = []): array
    {
        $url = ltrim($endpoint, '/');

        try {
            $response = $this->scopedClient->request($method, $url,$options);
            $statusCode =$response->getStatusCode();

            if ($statusCode >= 400) {$content = $response->getContent(false);$this->logger->error(sprintf('[%s] HTTP %d on %s %s', $this->serviceName,$statusCode, $method,$url), [
                    'response' => $content,
                ]);
                throw new GatewayException(
                    sprintf('API "%s" returned HTTP %d: %s', $this->serviceName,$statusCode, $content),$statusCode
                );
            }

            if ($statusCode === 204) {
                return [];
            }

            return $response->toArray(false);
        } catch (ExceptionInterface $e) {$this->logger->error(sprintf('[%s] Transport error on %s %s: %s', $this->serviceName,$method, $url,$e->getMessage()));
            throw new GatewayException(
                sprintf('API "%s" request failed: %s', $this->serviceName, $e->getMessage()), 0,$e
            );
        }
    }
}
EOF

echo "🔄 4. Переводим HttpCatalogProvider на работу через ApiGatewayInterface..."
cat << 'EOF' > src/Infrastructure/DataProvider/Http/HttpCatalogProvider.php
<?php

declare(strict_types=1);

namespace App\Infrastructure\DataProvider\Http;

use App\Application\Domain\Model\Location;
use App\Application\Domain\Model\Offer;
use App\Application\Domain\ValueObject\GeoPoint;
use App\Application\Port\Outbound\CatalogProviderInterface;
use App\Infrastructure\Common\Gateway\Contract\ApiGatewayInterface;
use RuntimeException;

final readonly class HttpCatalogProvider implements CatalogProviderInterface
{
    public function __construct(
        private ApiGatewayInterface $gateway,
    ) {}

    public function getRegionCategoriesWithCounts(string $regionId): array
    {
        // Пример вызова: $raw = $this->gateway->get("regions/{$regionId}/categories");
        throw new RuntimeException(sprintf('HTTP adapter mapping for region "%s" categories is not implemented yet.', $regionId));
    }

    public function searchLocations(
        string $regionId,
        ?string $categoryId = null,
        ?GeoPoint $originPoint = null,
        ?float $maxRadiusKm = null,
    ): array {
        throw new RuntimeException('HTTP adapter searchLocations not mapped yet.');
    }

    public function findLocationById(string $locationId): ?Location
    {
        throw new RuntimeException('HTTP adapter findLocationById not mapped yet.');
    }

    public function findOfferById(string $offerId): ?Offer
    {
        throw new RuntimeException('HTTP adapter findOfferById not mapped yet.');
    }

    public function getLocationOffersWithSuppliers(string $locationId, ?string $groupType = null): array
    {
        throw new RuntimeException('HTTP adapter getLocationOffersWithSuppliers not mapped yet.');
    }
}
EOF

echo "📝 5. Проверяем переменные окружения в .env..."
if ! grep -q "EXTERNAL_PLATFORM_API_TOKEN" .env 2>/dev/null; then
    cat << 'EOF' >> .env

###> External API Gateway Tokens ###
EXTERNAL_PLATFORM_API_TOKEN=
###< External API Gateway Tokens ###
EOF
fi

echo "⚙️ 6. Обновляем config/services.yaml..."
cat << 'EOF' > config/services.yaml
parameters:
    default_data_source: 'in_memory'
    default_dispatch_mode: 'sync'

    app.data_source: '%env(default:default_data_source:APP_DATA_SOURCE)%'
    app.dispatch_mode: '%env(default:default_dispatch_mode:APP_DISPATCH_MODE)%'

services:
    _defaults:
        autowire: true
        autoconfigure: true

    App\Application\:
        resource: '../src/Application/'
        exclude:
            - '../src/Application/Domain/Enum/'
            - '../src/Application/Domain/Model/'
            - '../src/Application/Domain/ValueObject/'
            - '../src/Application/DTO/'
            - '../src/Application/Exception/'

    App\Infrastructure\:
        resource: '../src/Infrastructure/'
        exclude:
            - '../src/Infrastructure/Common/Gateway/Exception/'

    App\Presentation\Http\:
        resource: '../src/Presentation/Http/'
        tags: ['controller.service_arguments']

    App\Presentation\Console\:
        resource: '../src/Presentation/Console/'

    # --- УНИВЕРСАЛЬНЫЕ ШЛЮЗЫ (новые API подключаются здесь без лишних классов) ---
    app.gateway.ticket_platform:
        class: App\Infrastructure\Common\Gateway\Http\SymfonyHttpGateway
        arguments:
            $baseUrl: '\%env(EXTERNAL_PLATFORM_API_URL)\%'$bearerToken: '%env(EXTERNAL_PLATFORM_API_TOKEN)%'
            $timeout: 10.0$serviceName: 'ticket_platform'

    # --- ДИНАМИЧЕСКАЯ ПОДМЕНА ИСТОЧНИКА ДАННЫХ КАТАЛОГА ---
    app.catalog_provider.in_memory:
        class: App\Infrastructure\DataProvider\InMemory\InMemoryCatalogProvider
        public: true

    app.catalog_provider.api:
        class: App\Infrastructure\DataProvider\Http\HttpCatalogProvider
        public: true
        arguments:
            $gateway: '@app.gateway.ticket_platform'

    App\Application\Port\Outbound\CatalogProviderInterface:
        factory: ['@service_container', 'get']
        arguments:
            - 'app.catalog_provider.%app.data_source%'

    # --- ХРАНИЛИЩЕ ЧЕРНОВИКОВ ВИЗАРДА (REDIS) ---
    App\Infrastructure\Persistence\Redis\RedisTripRepository:
        arguments:
            $redisUrl: '%env(REDIS_URL)%'

    App\Application\Port\Outbound\TripRepositoryInterface:
        alias: App\Infrastructure\Persistence\Redis\RedisTripRepository
EOF

echo "🧹 7. Очищаем кэш Symfony внутри контейнера tourism-php..."
docker compose exec -T tourism-php php bin/console cache:clear

echo "================================================================="
echo "✅ Чистый API Gateway настроен!"
echo "   Транспорт:  src/Infrastructure/Common/Gateway/ (3 файла)"
echo "   Адаптеры:   src/Infrastructure/DataProvider/Http/ и src/Infrastructure/ExternalApi/"
echo ""
echo "Чтобы подключить новый API, просто добавь 5 строк в config/services.yaml:"
echo "  app.gateway.<name>:"
echo "      class: App\\Infrastructure\\Common\\Gateway\\