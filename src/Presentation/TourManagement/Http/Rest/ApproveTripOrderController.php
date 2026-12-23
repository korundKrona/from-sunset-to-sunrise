<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\ApproveTripOrderUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\ApproveTripOrderRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class ApproveTripOrderController extends AbstractController
{
    public function __construct(
        private readonly ApproveTripOrderUseCaseInterface $approveTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders/{inviteCode}/approve', name: 'api_trip_orders_approve', methods: ['POST'])]
    #[OA\Post(summary: 'Approve participant and add pickup point to tour route')]
    #[OA\Parameter(name: 'inviteCode', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'TRIP-2CF090'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: ApproveTripOrderRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Participant approved',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Trip order not found')]
    #[OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Invalid pickup point')]
    public function __invoke(string $inviteCode, #[MapRequestPayload] ApproveTripOrderRequest $request): JsonResponse
    {
        return $this->json($this->approveTripOrderUseCase->execute(
            inviteCode: $inviteCode,
            participantId: $request->participantId,
            pickupPointId: $request->pickupPointId,
            customPickupCity: $request->customPickupCity,
            lat: $request->lat,
            lng: $request->lng,
        ));
    }
}
