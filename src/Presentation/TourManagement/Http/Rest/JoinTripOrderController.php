<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\JoinTripOrderUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\JoinTripOrderRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class JoinTripOrderController extends AbstractController
{
    public function __construct(
        private readonly JoinTripOrderUseCaseInterface $joinTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders/{inviteCode}/join', name: 'api_trip_orders_join', methods: ['POST'])]
    #[OA\Post(summary: 'Join a trip order via share link and recalculate split share')]
    #[OA\Parameter(name: 'inviteCode', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'TRIP-2CF090'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: JoinTripOrderRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Participant joined and split recalculated',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Trip order or user not found')]
    public function __invoke(string $inviteCode, #[MapRequestPayload] JoinTripOrderRequest $request): JsonResponse
    {
        return $this->json($this->joinTripOrderUseCase->execute(
            inviteCode: $inviteCode,
            name: $request->name,
            userId: $request->userId,
            pickupPointId: $request->pickupPointId,
            passportData: $request->passportData,
        ));
    }
}
