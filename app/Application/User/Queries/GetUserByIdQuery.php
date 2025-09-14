<?php

namespace App\Application\User\Queries;

use App\Domain\User\ValueObjects\UserId;

readonly class GetUserByIdQuery
{
    public function __construct(public UserId $userId) {}
}
