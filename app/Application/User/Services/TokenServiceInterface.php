<?php
namespace App\Application\User\Services;

use App\Domain\User\Entities\User;

interface TokenServiceInterface
{
    public function generate(User $user): string;
    public function revoke(string $token): void;
}
