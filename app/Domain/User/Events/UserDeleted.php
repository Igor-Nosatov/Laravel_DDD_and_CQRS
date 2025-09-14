<?php

namespace App\Domain\User\Events;

use App\Domain\User\ValueObjects\UserId;

readonly class UserDeleted
{
    public function __construct(
        private UserId $userId,
        private \DateTimeInterface $occurredAt
    ) {}

    public function userId(): UserId
    {
        return $this->userId;
    }
    public function occurredAt(): \DateTimeInterface
    {
        return $this->occurredAt;
    }
}
