<?php

namespace App\DTO\Registration;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CreateUserResponse',
    description: 'Response for successful user registration'
)]
class CreateUserResponse
{
    #[OA\Property(example: 1)]
    public function __construct(
        public readonly int $id,
        #[OA\Property(example: 'user@example.com')]
        public readonly string $email,
    ) {
    }
}
