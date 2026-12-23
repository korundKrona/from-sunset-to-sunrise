<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\Port\Inbound\ListTripOrdersUseCaseInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class ListTripOrdersController extends AbstractController
{
    public function __construct(
        private readonly ListTripOrdersUseCaseInterface $listTripOrdersUseCase,
    ) {
    }

    #[Route('/trip-orders', name: 'api_trip_orders_list', methods: ['GET'])]
    #[OA\Get(summary: 'List all trip orders for operator panel')]
    #[OA\Response(response: Response::HTTP_OK, description: 'List of trip orders')]
    public function __invoke(): JsonResponse
    {
        $items = $this->listTripOrdersUseCase->execute();

        return $this->json([
            'total' => count($items),
            'items' => $items,
        ]);
    }
}
