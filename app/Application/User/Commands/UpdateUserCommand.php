<?php

namespace App\Application\User\Commands;

use App\Domain\User\ValueObjects\{UserId, UserName};

readonly class UpdateUserCommand
{
    public function __construct(
        public UserId $userId,
        public ?UserName $name = null
    ) {}
}
