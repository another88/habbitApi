<?php

namespace App\Controller\Api\CreateUser\v1;

use App\DTO\Registration\CreateUserRequest;
use App\DTO\Registration\CreateUserResponse;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class Manager
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function create(CreateUserRequest $request): CreateUserResponse
    {
        // Check if email already exists
        if ($this->userRepository->findOneBy(['email' => $request->email])) {
            throw new ConflictHttpException('User with this email already exists');
        }

        $user = new User();
        $user->setEmail($request->email);

        $hashed = $this->passwordHasher->hashPassword($user, $request->password);
        $user->setPassword($hashed);

        $this->em->persist($user);
        $this->em->flush();

        return new CreateUserResponse(
            id: (int) $user->getId(),
            email: (string) $user->getEmail(),
        );
    }
}
