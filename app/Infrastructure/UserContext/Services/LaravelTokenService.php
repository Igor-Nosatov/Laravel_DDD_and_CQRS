<?php

namespace App\Infrastructure\UserContext\Services;

use App\Application\User\Services\TokenServiceInterface;
use App\Domain\User\Entities\User;
use App\Infrastructure\Models\User as EloquentUser;
use RuntimeException;

class LaravelTokenService implements TokenServiceInterface
{
    public function generate(User $user): string
    {
        $eloquentUser = EloquentUser::where('email', $user->email()->value())->first();

        if (!$eloquentUser) {
            throw new RuntimeException('User not found in DB for token generation.');
        }

        return $eloquentUser->createToken('AppToken', $eloquentUser->permissions())->accessToken;
    }

    public function revoke(string $token): void
    {
        // Implementation depends on your token storage strategy
    }
}


