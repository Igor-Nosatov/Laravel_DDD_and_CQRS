<?php

namespace App\Application\User\Commands;

use App\Domain\User\ValueObjects\UserId;

readonly class DeleteUserCommand
{
    public function __construct(
        public UserId $userId
    ) {}
}
