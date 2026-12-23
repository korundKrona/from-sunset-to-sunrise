<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\Common\DTO\GeoPointDTO;
use App\Application\TourManagement\DTO\CreatePickupPointDTO;
use App\Application\TourManagement\DTO\IncludedServiceDTO;
use App\Application\TourManagement\DTO\PackingItemDTO;
use App\Application\TourManagement\DTO\TourActivityDTO;
use App\Application\TourManagement\DTO\TourDayDTO;
use App\Application\TourManagement\DTO\TourExtraOptionDTO;
use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\TourManagement\DTO\UpdateTourCommand;
use App\Application\TourManagement\Port\Inbound\UpdateTourUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\CreateExtraOptionRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreateIncludedServiceRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreatePackingItemRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreatePickupPointRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreateTourActivityRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreateTourDayRequest;
use App\Presentation\TourManagement\Http\Rest\Request\CreateTourRequest;
use App\Presentation\TourManagement\Http\Rest\Request\GeoPointRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Tours')]
final class UpdateTourController extends AbstractController
{
    public function __construct(
        private readonly UpdateTourUseCaseInterface $updateTourUseCase,
    ) {
    }

    #[Route('/tours/{id<\d+>}', name: 'api_tours_update', methods: ['PUT'])]
    #[OA\Put(summary: 'Update an existing tour (tour_operator only)')]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))]
    #[OA\RequestBody(required: true, content: new OA\JsonContent(ref: new Model(type: CreateTourRequest::class)))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Tour updated',
        content: new OA\JsonContent(ref: new Model(type: TourResponseDTO::class)),
    )]
    #[OA\Response(response: Response::HTTP_FORBIDDEN, description: 'User is not a tour_operator')]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Tour or operator not found')]
    #[OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Validation or domain error')]
    public function __invoke(int $id, #[MapRequestPayload] CreateTourRequest $request): JsonResponse
    {
        $command = new UpdateTourCommand(
            tourId: $id,
            operatorId: $request->operatorId,
            title: $request->title,
            description: $request->description,
            basePrice: $request->basePrice,
            startCity: $request->startCity,
            endCity: $request->endCity,
            routePolyline: array_map(
                static fn (GeoPointRequest $point): GeoPointDTO => new GeoPointDTO($point->lat, $point->lng),
                $request->routePolyline,
            ),
            pickupPoints: array_map(
                static fn (CreatePickupPointRequest $point): CreatePickupPointDTO => new CreatePickupPointDTO(
                    cityName: $point->cityName,
                    lat: $point->lat,
                    lng: $point->lng,
                    priceModifier: $point->priceModifier,
                    addedMinutes: $point->addedMinutes,
                ),
                $request->pickupPoints,
            ),
            includedServices: $request->includedServices,
            enRoutePickup: $request->enRoutePickup,
            availableSeats: $request->availableSeats,
            onlinePayment: $request->onlinePayment,
            imageUrl: $request->imageUrl,
            shortDescription: $request->shortDescription,
            galleryUrls: $request->galleryUrls,
            bookingMechanics: $request->bookingMechanics,
            offerType: $request->offerType,
            bookedParticipants: $request->bookedParticipants,
            minParticipants: $request->minParticipants,
            tourStatus: $request->tourStatus,
            durationText: $request->durationText,
            terms: $request->terms,
            weatherNotice: $request->weatherNotice,
            rating: $request->rating,
            reviewsCount: $request->reviewsCount,
            includedServiceItems: array_map(
                static fn (CreateIncludedServiceRequest $service): IncludedServiceDTO => new IncludedServiceDTO(
                    code: $service->code,
                    title: $service->title,
                    description: $service->description,
                ),
                $request->includedServiceItems,
            ),
            days: array_map(
                static fn (CreateTourDayRequest $day): TourDayDTO => new TourDayDTO(
                    dayNumber: $day->dayNumber,
                    title: $day->title,
                    departureTime: $day->departureTime,
                    arrivalLocation: $day->arrivalLocation,
                    arrivalTime: $day->arrivalTime,
                    cityPickupStatus: $day->cityPickupStatus,
                    cityPickupPrice: $day->cityPickupPrice,
                    activities: array_map(
                        static fn (CreateTourActivityRequest $activity): TourActivityDTO => new TourActivityDTO(
                            startTime: $activity->startTime,
                            endTime: $activity->endTime,
                            type: $activity->type,
                            title: $activity->title,
                            location: $activity->location,
                            description: $activity->description,
                            paymentStatus: $activity->paymentStatus,
                            price: $activity->price,
                        ),
                        $day->activities,
                    ),
                ),
                $request->days,
            ),
            packingItems: array_map(
                static fn (CreatePackingItemRequest $item): PackingItemDTO => new PackingItemDTO(
                    id: null,
                    category: $item->category,
                    title: $item->title,
                    status: $item->status,
                    seasonNote: $item->seasonNote,
                ),
                $request->packingItems,
            ),
            extraOptions: array_map(
                static fn (CreateExtraOptionRequest $opt): TourExtraOptionDTO => new TourExtraOptionDTO(
                    code: $opt->code,
                    title: $opt->title,
                    price: $opt->price,
                ),
                $request->extraOptions,
            ),
        );

        return $this->json($this->updateTourUseCase->execute($command));
    }
}
