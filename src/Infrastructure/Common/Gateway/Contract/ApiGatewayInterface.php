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
