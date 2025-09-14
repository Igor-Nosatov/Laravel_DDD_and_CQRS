<?php

namespace App\Infrastructure\Http\Controllers\API;

use App\Application\User\Commands\{RegisterUserCommand, LoginUserCommand, UpdateUserCommand, DeleteUserCommand};
use App\Application\User\Handlers\{RegisterUserHandler, LoginUserHandler, UpdateUserHandler, DeleteUserHandler};
use App\Application\User\Services\TokenServiceInterface;
use App\Domain\User\Exceptions\{UserNotFoundException, InvalidCredentialsException, EmailAlreadyExistsException};
use App\Domain\User\ValueObjects\{UserName, Email, Password, UserId};
use App\Domain\User\Enums\UserRole;
use App\Infrastructure\Http\Controllers\Controller;
use App\Infrastructure\Http\Requests\{RegisterUserRequest, LoginUserRequest, UpdateUserRequest, DeleteUserRequest};
use App\Infrastructure\Models\User as EloquentUser;
use Illuminate\Http\JsonResponse; 

class AuthController extends Controller
{
    public function __construct(
        private RegisterUserHandler $registerHandler,
        private LoginUserHandler $loginHandler,
        private UpdateUserHandler $updateHandler,
        private DeleteUserHandler $deleteHandler,
        private TokenServiceInterface $tokenService
    ) {}

    public function register(RegisterUserRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $command = new RegisterUserCommand(
                new UserName($data['name']),
                new Email($data['email']),
                new Password($data['password']),
                UserRole::from($data['role'])
            );

            $user = $this->registerHandler->handle($command);
            $token = $this->tokenService->generate($user);

            return response()->json([
                'success' => true,
                'message' => 'User registered successfully',
                'token' => $token,
                'user' => [
                    'id' => $user->id()->value(),
                    'name' => $user->name()->value(),
                    'email' => $user->email()->value(),
                    'role' => $user->role()->value
                ]
            ], 201);
        } catch (EmailAlreadyExistsException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function login(LoginUserRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $command = new LoginUserCommand(
                new Email($data['email']),
                new Password($data['password'])
            );

            $user = $this->loginHandler->handle($command);
            $token = $this->tokenService->generate($user);

            return response()->json([
                'success' => true,
                'message' => 'User logged in successfully',
                'token' => $token,
                'user' => [
                    'id' => $user->id()->value(),
                    'name' => $user->name()->value(),
                    'email' => $user->email()->value(),
                    'role' => $user->role()->value
                ]
            ]);
        } catch (UserNotFoundException | InvalidCredentialsException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
    }

    public function updateUser(UpdateUserRequest $request, EloquentUser $user): JsonResponse
    {
        try {
            $data = $request->validated();

            $command = new UpdateUserCommand(
                new UserId($user->id),
                isset($data['name']) ? new UserName($data['name']) : null
            );

            $updatedUser = $this->updateHandler->handle($command);

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $updatedUser->id()->value(),
                    'name' => $updatedUser->name()->value(),
                    'email' => $updatedUser->email()->value(),
                    'role' => $updatedUser->role()->value
                ]
            ]);
        } catch (UserNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function deleteUser(DeleteUserRequest $request, EloquentUser $user): JsonResponse
    {
        try {
            $command = new DeleteUserCommand(new UserId($user->id));
            $this->deleteHandler->handle($command);

            return response()->json([
                'success' => true,
                'message' => 'User deleted'
            ]);
        } catch (UserNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }
}
