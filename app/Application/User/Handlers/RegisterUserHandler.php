<?php

namespace App\Application\User\Handlers;

use App\Application\User\Commands\RegisterUserCommand;
use App\Domain\User\Entities\User;
use App\Domain\User\Events\UserRegistered;
use App\Domain\User\Exceptions\EmailAlreadyExistsException;
use App\Domain\User\Repositories\UserRepositoryInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

class RegisterUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function handle(RegisterUserCommand $command): User
    {
        if ($this->userRepository->existsByEmail($command->email)) {
            throw new EmailAlreadyExistsException();
        }

        $user = User::create(
            $command->name,
            $command->email,
            $command->password->hash(),
            $command->role
        );

        $this->userRepository->save($user);

        $this->eventDispatcher->dispatch(
            new UserRegistered($user, new \DateTimeImmutable())
        );

        return $user;
    }
}
