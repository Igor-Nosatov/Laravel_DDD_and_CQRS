<?php
namespace App\Application\User\Commands;

use App\Domain\User\ValueObjects\{Password,Email};

readonly class LoginUserCommand
{
    public function __construct(
        public Email $email,
        public Password $password
    ) {}
}