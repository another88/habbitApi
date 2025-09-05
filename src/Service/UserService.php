<?php

namespace App\Service;

use App\DTO\Registration\CreateUserRequest;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function createUser(CreateUserRequest $createUserRequest): User
    {
        $user = new User();
        $user->setEmail($createUserRequest->email);
        $user->setPassword(
            $this->passwordHasher->hashPassword(
                $user,
                $createUserRequest->password
            )
        );

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}
