<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\ConfirmTripOrderUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\ConfirmTripOrderRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class ConfirmTripOrderController extends AbstractController
{
    public function __construct(
        private readonly ConfirmTripOrderUseCaseInterface $confirmTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders/{inviteCode}/confirm', name: 'api_trip_orders_confirm', methods: ['POST'])]
    #[OA\Post(summary: 'Confirm trip order by tour operator and start 30-minute payment timer')]
    #[OA\Parameter(name: 'inviteCode', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'TRIP-2CF090'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: ConfirmTripOrderRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Order confirmed by operator, payment unlocked for 30 minutes',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_FORBIDDEN, description: 'User is not a tour_operator')]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Order or operator not found')]
    public function __invoke(string $inviteCode, #[MapRequestPayload] ConfirmTripOrderRequest $request): JsonResponse
    {
        return $this->json($this->confirmTripOrderUseCase->execute($inviteCode, $request->operatorId));
    }
}
