<?php

namespace App\Application\User\Handlers;

use App\Application\User\Commands\DeleteUserCommand;
use App\Domain\User\Events\UserDeleted;
use App\Domain\User\Exceptions\UserNotFoundException;
use App\Domain\User\Repositories\UserRepositoryInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

class DeleteUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function handle(DeleteUserCommand $command): void
    {
        $user = $this->userRepository->findById($command->userId);
        
        if (!$user) {
            throw new UserNotFoundException();
        }

        $this->userRepository->delete($command->userId);

        $this->eventDispatcher->dispatch(
            new UserDeleted($command->userId, new \DateTimeImmutable())
        );
    }
}