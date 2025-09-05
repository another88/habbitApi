<?php

namespace App\Controller\Api\CreateUser\v1;

use App\DTO\Registration\CreateUserRequest;
use App\DTO\Registration\CreateUserResponse;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
class Controller
{
    public function __construct(
        private readonly Manager $manager,
    ) {
    }

    #[Route(path: '/api/v1/user', methods: ['POST'])]
    #[OA\Post(
        path: '/api/v1/user',
        summary: 'Register a new user',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                    new OA\Property(property: 'password', type: 'string', example: 'StrongPassw0rd!'),
                ]
            )
        ),
        tags: ['Registration'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'email', type: 'string', example: 'user@example.com'),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Validation failed'),
            new OA\Response(response: 409, description: 'User already exists')
        ]
    )]
    public function __invoke(#[MapRequestPayload] CreateUserRequest $request): JsonResponse
    {
        $dto = $this->manager->create($request);
        return new JsonResponse($dto, JsonResponse::HTTP_CREATED);
    }
}
