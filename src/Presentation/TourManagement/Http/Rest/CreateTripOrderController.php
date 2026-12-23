<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\CreateTripOrderCommand;
use App\Application\TourManagement\DTO\TripOrderResponse;
use App\Application\TourManagement\Port\Inbound\CreateTripOrderUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\CreateTripOrderRequest;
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
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Tour or user not found')]
    #[OA\Response(response: Response::HTTP_CONFLICT, description: 'Invite code already exists')]
    #[OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Invalid pickup point or validation error')]
    public function __invoke(#[MapRequestPayload] CreateTripOrderRequest $request): JsonResponse
    {
        $response = $this->createTripOrderUseCase->execute(new CreateTripOrderCommand(
            tourId: $request->tourId,
            userId: $request->userId,
            pickupPointId: $request->pickupPointId,
            customPickupCity: $request->customPickupCity,
            customPickupLat: $request->customPickupLat,
            customPickupLng: $request->customPickupLng,
            inviteCode: $request->inviteCode,
            travelersCount: $request->travelersCount,
            daysCount: $request->daysCount,
            departureDate: $request->departureDate,
            selectedOptions: $request->selectedOptions,
            transferOption: $request->transferOption,
            flightOption: $request->flightOption,
            accommodationOption: $request->accommodationOption,
            paymentMode: $request->paymentMode,
            participants: $request->participants,
        ));

        return $this->json($response, Response::HTTP_CREATED);
    }
}
