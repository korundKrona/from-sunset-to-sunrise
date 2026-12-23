<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\PayTripOrderUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\PayTripOrderRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class PayTripOrderController extends AbstractController
{
    public function __construct(
        private readonly PayTripOrderUseCaseInterface $payTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders/{inviteCode}/pay', name: 'api_trip_orders_pay', methods: ['POST'])]
    #[OA\Post(summary: 'Pay for a trip order (full or split)')]
    #[OA\Parameter(name: 'inviteCode', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'TRIP-2CF090'))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: PayTripOrderRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Payment applied',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Trip order not found')]
    public function __invoke(string $inviteCode, #[MapRequestPayload] PayTripOrderRequest $request): JsonResponse
    {
        return $this->json($this->payTripOrderUseCase->execute(
            inviteCode: $inviteCode,
            mode: $request->mode,
            participantId: $request->participantId,
        ));
    }
}
