#!/usr/bin/env bash
set -e

if [ ! -d "src/Infrastructure/Common/Gateway" ]; then
    echo "❌ Сначала запусти generate_gateway.sh, чтобы создать общий транспорт в src/Infrastructure/Common/Gateway/."
    exit 1
fi

RAW_NAME="${1:-}"
if [ -z "$RAW_NAME" ]; then
    read -r -p "Введи имя нового API (например: YooKassa, Weather, YandexMaps): " RAW_NAME
fi

if [ -z "$RAW_NAME" ]; then
    echo "❌ Имя не может быть пустым."
    exit 1
fi

# Приводим имя к PascalCase, snake_case и UPPER_SNAKE_CASE
CLASS_NAME="$(echo "$RAW_NAME" | sed -E 's/[^a-zA-Z0-9]+/ /g' | awk '{for(i=1;i<=NF;i++) $i=toupper(substr($i,1,1)) tolower(substr($i,2))}1' OFS='')"
SNAKE_NAME="$(echo "$RAW_NAME" | sed -E 's/([a-z0-9])([A-Z])/\1_\2/g' | tr '[:upper:]' '[:lower:]' | sed -E 's/[^a-z0-9]+/_/g' | sed -E 's/^_+|_+$//g')"
ENV_PREFIX="$(echo "$SNAKE_NAME" | tr '[:lower:]' '[:upper:]')"

DTO_DIR="src/Application/Common/DTO"
DTO_FILE="${DTO_DIR}/ApiResponseDTO.php"

PORT_DIR="src/Application/Common/Port/Outbound"
PORT_FILE="${PORT_DIR}/${CLASS_NAME}GatewayInterface.php"

API_DIR="src/Infrastructure/Common/ExternalApi/${CLASS_NAME}"
API_FILE="${API_DIR}/${CLASS_NAME}ApiClient.php"

SERVICE_ID="app.gateway.${SNAKE_NAME}"

mkdir -p "$DTO_DIR"
mkdir -p "$PORT_DIR"
mkdir -p "$API_DIR"

if [ ! -f "$DTO_FILE" ]; then
    echo "📦 1. Создаем дефолтный ${DTO_FILE}..."
    cat << 'EOF' > "$DTO_FILE"
<?php

declare(strict_types=1);

namespace App\Application\Common\DTO;

final readonly class ApiResponseDTO
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        public array $data,
        public int $statusCode = 200,
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
EOF
else
    echo "📦 1. Дефолтный ${DTO_FILE} уже существует — пропускаем."
fi

echo "🔌 2. Создаем порт в Application/Common: ${PORT_FILE}..."
cat << EOF > "$PORT_FILE"
<?php

declare(strict_types=1);

namespace App\Application\Common\Port\Outbound;

use App\Application\Common\DTO\ApiResponseDTO;

interface ${CLASS_NAME}GatewayInterface
{
    /**
     * Замени этот метод на конкретные бизнес-методы для ${CLASS_NAME}.
     *
     * @param array<string, mixed> \$query
     */
    public function fetch(string \$endpoint, array \$query = []): ApiResponseDTO;
}
EOF

echo "🏗️ 3. Создаем адаптер в Infrastructure/Common: ${API_FILE}..."
cat << EOF > "$API_FILE"
<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\ExternalApi\\${CLASS_NAME};

use App\Application\Common\DTO\ApiResponseDTO;
use App\Application\Common\Port\Outbound\\${CLASS_NAME}GatewayInterface;
use App\Infrastructure\Common\Gateway\Contract\ApiGatewayInterface;

final readonly class ${CLASS_NAME}ApiClient implements ${CLASS_NAME}GatewayInterface
{
    public function __construct(
        private ApiGatewayInterface \$gateway,
    ) {}

    public function fetch(string \$endpoint, array \$query = []): ApiResponseDTO
    {
        return new ApiResponseDTO(
            data: \$this->gateway->get(\$endpoint, \$query),
        );
    }
}
EOF

echo "📝 4. Добавляем переменные окружения в .env..."
if ! grep -q "${ENV_PREFIX}_API_URL" .env 2>/dev/null; then
    cat << EOF >> .env

###> External API: ${CLASS_NAME} ###
${ENV_PREFIX}_API_URL=https://api.${SNAKE_NAME}.example/v1
${ENV_PREFIX}_API_TOKEN=
###< External API: ${CLASS_NAME} ###
EOF
fi

echo "⚙️ 5. Регистрируем шлюз, клиент и алиас порта в config/services.yaml..."
if ! grep -q "${SERVICE_ID}" config/services.yaml 2>/dev/null; then
    cat << EOF >> config/services.yaml

    # --- EXTERNAL API: ${CLASS_NAME} ---
    ${SERVICE_ID}:
        class: App\Infrastructure\Common\Gateway\Http\SymfonyHttpGateway
        arguments:
            \$baseUrl: '%env(${ENV_PREFIX}_API_URL)%'
            \$bearerToken: '%env(${ENV_PREFIX}_API_TOKEN)%'
            \$timeout: 10.0
            \$serviceName: '${SNAKE_NAME}'

    App\Infrastructure\Common\ExternalApi\\${CLASS_NAME}\\${CLASS_NAME}ApiClient:
        arguments:
            \$gateway: '@${SERVICE_ID}'

    App\Application\Common\Port\Outbound\\${CLASS_NAME}GatewayInterface:
        alias: App\Infrastructure\Common\ExternalApi\\${CLASS_NAME}\\${CLASS_NAME}ApiClient
EOF
fi

echo "🧹 6. Очищаем кэш Symfony..."
docker compose exec -T tourism-php php bin/console cache:clear

echo "================================================================="
echo "✅ API '${CLASS_NAME}' успешно создано!"
echo "   DTO (дефолтный):           ${DTO_FILE}"
echo "   Порт (Application/Common): ${PORT_FILE}"
echo "   Адаптер (Infra/Common):    ${API_FILE}"
echo "   .env:                      ${ENV_PREFIX}_API_URL / ${ENV_PREFIX}_API_TOKEN"
echo "   Шлюз DI:                   @${SERVICE_ID}"
echo ""
echo "В слое Application внедряй только интерфейс:"
echo "  use App\\Application\\Common\\Port\\Outbound\\${CLASS_NAME}GatewayInterface;"
echo "================================================================="