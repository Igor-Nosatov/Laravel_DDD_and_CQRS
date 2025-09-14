<?php

namespace App\Domain\User\Entities;

use App\Domain\User\ValueObjects\{UserId, UserName, Email, HashedPassword};
use App\Domain\User\Enums\UserRole;

class User
{
    private array $permissions = [];

    public function __construct(
        private UserId $id,
        private UserName $name,
        private Email $email,
        private HashedPassword $password,
        private UserRole $role,
        private \DateTimeInterface $createdAt,
        private ?\DateTimeInterface $updatedAt = null
    ) {}

    public static function create(
        UserName $name,
        Email $email,
        HashedPassword $password,
        UserRole $role
    ): self {
        return new self(
            UserId::generate(),
            $name,
            $email,
            $password,
            $role,
            new \DateTimeImmutable()
        );
    }

    public function changeName(UserName $newName): void
    {
        $this->name = $newName;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function changePassword(HashedPassword $newPassword): void
    {
        $this->password = $newPassword;
        $this->updatedAt = new \DateTimeImmutable();
    }

    // Getters
    public function id(): UserId
    {
        return $this->id;
    }
    public function name(): UserName
    {
        return $this->name;
    }
    public function email(): Email
    {
        return $this->email;
    }
    public function password(): HashedPassword
    {
        return $this->password;
    }
    public function role(): UserRole
    {
        return $this->role;
    }
    public function createdAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }
    public function updatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }

    public function setPermissions(array $permissions): void
    {
        $this->permissions = $permissions;
    }
}
