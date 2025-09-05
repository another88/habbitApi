<?php

namespace App\DTO\Registration;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CreateUserRequest',
    required: ['email', 'password'],
    description: 'Registration request payload'
)]
class CreateUserRequest
{
    #[OA\Property(example: 'user@example.com')]
    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;

    #[OA\Property(example: 'StrongPassw0rd!')]
    #[Assert\NotBlank]
    public ?string $password = null;
}
