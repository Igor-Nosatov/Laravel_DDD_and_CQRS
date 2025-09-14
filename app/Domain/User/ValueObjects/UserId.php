<?php
namespace App\Domain\User\ValueObjects;

readonly class UserId
{
    public function __construct(private string $value)
    {
        if (empty($value)) {
            throw new \InvalidArgumentException('User ID cannot be empty');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public static function generate(): self
    {
        return new self((string) \Illuminate\Support\Str::uuid());
    }

    public function equals(UserId $other): bool
    {
        return $this->value === $other->value;
    }
}