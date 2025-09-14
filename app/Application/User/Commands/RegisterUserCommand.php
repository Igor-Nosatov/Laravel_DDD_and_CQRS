<?php
namespace App\Application\User\Commands;

use App\Domain\User\ValueObjects\{UserName, Email, Password};
use App\Domain\User\Enums\UserRole;

readonly class RegisterUserCommand
{
    public function __construct(
        public UserName $name,
        public Email $email,
        public Password $password,
        public UserRole $role
    ) {}
}