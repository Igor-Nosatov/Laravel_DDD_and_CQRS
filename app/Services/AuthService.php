<?php

namespace App\Services;

use App\Infrastructure\Models\User;
use App\DTOs\RegisterUserDTO;
use App\DTOs\LoginUserDTO;
use App\DTOs\UpdateUserDTO;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(RegisterUserDTO $dto): User
    {
        $user = User::create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
        ]);

        $user->assignRole($dto->role->value);

        return $user;
    }

    public function login(LoginUserDTO $dto): User
    {
        $user = User::where('email', $dto->email)->first();

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $user;
    }

    public function updateUser(User $user, UpdateUserDTO $dto): User
    {
        $data = array_filter([
            'name' => $dto->name,
        ]);

        $user->update($data);

        return $user;
    }

    public function deleteUser(User $user): void
    {
        $user->delete();
    }

    public function generateToken(User $user): string
    {
        return $user->createToken('AppToken', $user->permissions())->accessToken;
    }
}
