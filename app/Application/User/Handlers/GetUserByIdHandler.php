<?php

namespace App\Application\User\Handlers;

use App\Application\User\Queries\GetUserByIdQuery;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;

class GetUserByIdHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function handle(GetUserByIdQuery $query): ?User
    {
        return $this->userRepository->findById($query->userId);
    }
}
