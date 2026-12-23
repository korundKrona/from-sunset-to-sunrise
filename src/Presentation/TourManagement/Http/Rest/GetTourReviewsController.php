<?php

declare(strict_types=1);

namespace App\Presentation\TourManagement\Http\Rest;

use App\Application\TourManagement\DTO\TourReviewsResponseDTO;
use App\Application\TourManagement\Port\Inbound\GetTourReviewsUseCaseInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Tours')]
final class GetTourReviewsController extends AbstractController
{
    public function __construct(
        private readonly GetTourReviewsUseCaseInterface $getTourReviewsUseCase,
    ) {
    }

    #[Route('/tours/{id<\d+>}/reviews', name: 'api_tours_reviews', methods: ['GET'])]
    #[OA\Get(summary: 'Get paginated reviews for a tour')]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))]
    #[OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1, minimum: 1))]
    #[OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 10, minimum: 1, maximum: 50))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Paginated tour reviews',
        content: new OA\JsonContent(ref: new Model(type: TourReviewsResponseDTO::class)),
    )]
    #[OA\Response(response: Response::HTTP_NOT_FOUND, description: 'Tour not found')]
    public function __invoke(int $id, Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);

        return $this->json($this->getTourReviewsUseCase->execute($id, $page, $limit));
    }
}
