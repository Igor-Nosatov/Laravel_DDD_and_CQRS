<?php
namespace App\Domain\User\ValueObjects;

readonly class HashedPassword
{
    public function __construct(private string $value) {}

    public function value(): string
    {
        return $this->value;
    }

    public function verify(Password $password): bool
    {
        return password_verify($password->value(), $this->value);
    }
}