<?php

namespace App\Application\User\Handlers;

use App\Application\User\Queries\GetUserByEmailQuery;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;

class GetUserByEmailHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function handle(GetUserByEmailQuery $query): ?User
    {
        return $this->userRepository->findByEmail($query->email);
    }
}
