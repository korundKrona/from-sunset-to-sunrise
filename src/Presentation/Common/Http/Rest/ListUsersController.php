<?php

declare(strict_types=1);

namespace App\Presentation\Common\Http\Rest;

use App\Application\Common\DTO\ListUsersResponse;
use App\Application\Common\Port\Inbound\ListUsersUseCaseInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Users')]
final class ListUsersController extends AbstractController
{
    public function __construct(
        private readonly ListUsersUseCaseInterface $listUsersUseCase,
    ) {
    }

    #[Route('/users', name: 'api_users_list', methods: ['GET'])]
    #[OA\Get(summary: 'Get all users')]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'List of users',
        content: new OA\JsonContent(ref: new Model(type: ListUsersResponse::class)),
    )]
    public function __invoke(): JsonResponse
    {
        return $this->json($this->listUsersUseCase->execute());
    }
}
