<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\SearchToursQuery;
use App\Application\TourManagement\DTO\SearchToursResponse;
use App\Application\TourManagement\Port\Inbound\SearchToursUseCaseInterface;
use App\Presentation\TourManagement\Http\Rest\Request\SearchToursRequest;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Tours')]
final class ListToursController extends AbstractController
{
    public function __construct(
        private readonly SearchToursUseCaseInterface $searchToursUseCase,
    ) {
    }

    #[Route('/tours', name: 'api_tours_list', methods: ['GET'])]
    #[OA\Get(summary: 'Search tours with optional filters')]
    #[OA\Parameter(name: 'city', in: 'query', required: false, description: 'Departure or destination city', schema: new OA\Schema(type: 'string', example: 'Новосибирск'))]
    #[OA\Parameter(name: 'en_route_pickup', in: 'query', required: false, description: 'Whether en-route pickup is available', schema: new OA\Schema(type: 'boolean'))]
    #[OA\Parameter(name: 'online_payment', in: 'query', required: false, description: 'Whether online payment is available', schema: new OA\Schema(type: 'boolean'))]
    #[OA\Parameter(name: 'services', in: 'query', required: false, description: 'Comma-separated list of required services (flight,transfer,guide,meals,accommodation)', schema: new OA\Schema(type: 'string', example: 'transfer,guide'))]
    #[OA\Parameter(name: 'min_seats', in: 'query', required: false, description: 'Minimum number of available seats', schema: new OA\Schema(type: 'integer', minimum: 0, example: 2))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'List of matching tours',
        content: new OA\JsonContent(ref: new Model(type: SearchToursResponse::class)),
    )]
    public function __invoke(#[MapQueryString] SearchToursRequest $request = new SearchToursRequest()): JsonResponse
    {
        $services = [];
        if ($request->services !== null && trim($request->services) !== '') {
            $services = array_values(array_filter(
                array_map('trim', explode(',', $request->services)),
                static fn (string $service): bool => $service !== '',
            ));
        }

        $response = $this->searchToursUseCase->execute(new SearchToursQuery(
            city: $request->city,
            enRoutePickup: $request->en_route_pickup,
            onlinePayment: $request->online_payment,
            services: $services,
            minSeats: $request->min_seats,
        ));

        return $this->json($response);
    }
}
