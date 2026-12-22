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
