<?php

namespace Tests\Unit\Application\User\Handlers;

use App\Application\User\Commands\RegisterUserCommand;
use App\Application\User\Handlers\RegisterUserHandler;
use App\Domain\User\Enums\UserRole;
use App\Domain\User\Exceptions\EmailAlreadyExistsException;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\{UserName, Email, Password};
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;

class RegisterUserHandlerTest extends TestCase
{
    public function test_registers_user_successfully(): void
    {
        $repository = $this->createMock(UserRepositoryInterface::class);
        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);

        $repository->expects($this->once())
            ->method('existsByEmail')
            ->willReturn(false);

        $repository->expects($this->once())
            ->method('save');

        $handler = new RegisterUserHandler($repository, $eventDispatcher);

        $command = new RegisterUserCommand(
            new UserName('John Doe'),
            new Email('john@example.com'),
            new Password('password123'),
            UserRole::USER
        );

        $user = $handler->handle($command);

        $this->assertEquals('John Doe', $user->name()->value());
        $this->assertEquals('john@example.com', $user->email()->value());
    }

    public function test_throws_exception_when_email_exists(): void
    {
        $repository = $this->createMock(UserRepositoryInterface::class);
        $eventDispatcher = $this->createMock(EventDispatcherInterface::class);

        $repository->expects($this->once())
            ->method('existsByEmail')
            ->willReturn(true);

        $handler = new RegisterUserHandler($repository, $eventDispatcher);

        $command = new RegisterUserCommand(
            new UserName('John Doe'),
            new Email('existing@example.com'),
            new Password('password123'),
            UserRole::USER
        );

        $this->expectException(EmailAlreadyExistsException::class);
        $handler->handle($command);
    }
}
