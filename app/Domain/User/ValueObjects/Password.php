<?php 
namespace App\Domain\User\ValueObjects;

readonly class Password
{
    public function __construct(private string $value)
    {
        if (strlen($value) < 8) {
            throw new \InvalidArgumentException('Password must be at least 8 characters');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function hash(): HashedPassword
    {
        return new HashedPassword(password_hash($this->value, PASSWORD_DEFAULT));
    }
}