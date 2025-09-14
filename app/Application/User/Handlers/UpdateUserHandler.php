<?php

namespace App\Application\User\Handlers;

use App\Application\User\Commands\UpdateUserCommand;
use App\Domain\User\Entities\User;
use App\Domain\User\Events\UserUpdated;
use App\Domain\User\Exceptions\UserNotFoundException;
use App\Domain\User\Repositories\UserRepositoryInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

class UpdateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function handle(UpdateUserCommand $command): User
    {
        $user = $this->userRepository->findById($command->userId);

        if (!$user) {
            throw new UserNotFoundException();
        }

        if ($command->name !== null) {
            $user->changeName($command->name);
        }

        $this->userRepository->save($user);

        $this->eventDispatcher->dispatch(
            new UserUpdated($user, new \DateTimeImmutable())
        );

        return $user;
    }
}
