<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TourResponseDTO;
use App\Application\TourManagement\Port\Inbound\GetTourUseCaseInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Tours')]
final class GetTourController extends AbstractController
{
    public function __construct(
        private readonly GetTourUseCaseInterface $getTourUseCase,
    ) {
    }

    #[Route('/tours/{id<\d+>}', name: 'api_tours_get', methods: ['GET'])]
    #[OA\Get(summary: 'Get full tour details by ID')]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Tour details',
        content: new OA\JsonContent(ref: new Model(type: TourResponseDTO::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Tour not found')]
    public function __invoke(int $id): JsonResponse
    {
        return $this->json($this->getTourUseCase->execute($id));
    }
}
