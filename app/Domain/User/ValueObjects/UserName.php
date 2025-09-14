<?php
namespace App\Domain\User\ValueObjects;

readonly class UserName
{
    public function __construct(private string $value)
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('Name cannot be empty');
        }
        
        if (strlen($value) > 255) {
            throw new \InvalidArgumentException('Name cannot exceed 255 characters');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(UserName $other): bool
    {
        return $this->value === $other->value;
    }
}