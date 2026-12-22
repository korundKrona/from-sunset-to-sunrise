<?php

declare(strict_types=1);

namespace App\Presentation\Common\Http\Rest;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class HealthCheckController extends AbstractController
{
    #[Route('/health', name: 'api_health_check', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        return $this->json([
            'status' => 'ok',
            'php_version' => PHP_VERSION,
            'data_source' => $_ENV['APP_DATA_SOURCE'] ?? 'unknown',
            'dispatch_mode' => $_ENV['APP_DISPATCH_MODE'] ?? 'unknown',
        ]);
    }
}
