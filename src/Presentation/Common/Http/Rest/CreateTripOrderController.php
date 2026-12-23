<?php

declare(strict_types=1);

namespace App\Presentation\Common\Http\Rest;

use App\Application\Common\DTO\CreateTripOrderCommand;
use App\Application\Common\DTO\TripOrderResponse;
use App\Application\Common\Port\Inbound\CreateTripOrderUseCaseInterface;
use App\Presentation\Common\Http\Rest\Request\CreateTripOrderRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'TripOrders')]
final class CreateTripOrderController extends AbstractController
{
    public function __construct(
        private readonly CreateTripOrderUseCaseInterface $createTripOrderUseCase,
    ) {
    }

    #[Route('/trip-orders', name: 'api_trip_orders_create', methods: ['POST'])]
    #[OA\Post(summary: 'Create a group trip order for a tour')]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: CreateTripOrderRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Trip order created',
        content: new OA\JsonContent(ref: new Model(type: TripOrderResponse::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Tour not found')]
    #[OA\Response(response: Response::HTTP_CONFLICT, description: 'Invite code already exists')]
    public function __invoke(#[MapRequestPayload] CreateTripOrderRequest $request): JsonResponse
    {
        $response = $this->createTripOrderUseCase->execute(new CreateTripOrderCommand(
            tourId: $request->tourId,
            inviteCode: $request->inviteCode,
        ));

        return $this->json($response, Response::HTTP_CREATED);
    }
}
