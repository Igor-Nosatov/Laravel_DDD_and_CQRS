<?php

namespace App\Application\User\Queries;

use App\Domain\User\ValueObjects\Email;

readonly class GetUserByEmailQuery
{
    public function __construct(public Email $email) {}
}
