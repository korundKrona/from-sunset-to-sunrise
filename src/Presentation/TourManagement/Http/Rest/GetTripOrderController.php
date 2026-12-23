<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\GetTripOrderUseCaseInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class GetTripOrderController extends AbstractController
{
    public function __construct(
        private readonly GetTripOrderUseCaseInterface $getTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders/{inviteCode}', name: 'api_trip_orders_get', methods: ['GET'])]
    #[OA\Get(summary: 'Get trip order state by invite code')]
    #[OA\Parameter(name: 'inviteCode', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'TRIP-2CF090'))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Trip order state',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Trip order not found')]
    public function __invoke(string $inviteCode): JsonResponse
    {
        return $this->json($this->getTripOrderUseCase->execute($inviteCode));
    }
}
