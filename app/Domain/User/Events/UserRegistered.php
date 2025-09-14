<?php

namespace App\Domain\User\Events;

use App\Domain\User\Entities\User;

readonly class UserRegistered
{
    public function __construct(
        private User $user,
        private \DateTimeInterface $occurredAt
    ) {}

    public function user(): User
    {
        return $this->user;
    }
    public function occurredAt(): \DateTimeInterface
    {
        return $this->occurredAt;
    }
}
