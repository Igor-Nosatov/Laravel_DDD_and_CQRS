<?php

namespace App\Application\User\Handlers;

use App\Application\User\Commands\LoginUserCommand;
use App\Domain\User\Entities\User;
use App\Domain\User\Events\UserLogged;
use App\Domain\User\Exceptions\{UserNotFoundException, InvalidCredentialsException};
use App\Domain\User\Repositories\UserRepositoryInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

class LoginUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function handle(LoginUserCommand $command)
    {
        $user = $this->userRepository->findByEmail($command->email);

        if (!$user) {
            throw new UserNotFoundException();
        }

        if (!$user->password()->verify($command->password)) {
            throw new InvalidCredentialsException();
        }

        $this->eventDispatcher->dispatch(
            new UserLogged($user, new \DateTimeImmutable())
        );

        return $user;
    }
}
