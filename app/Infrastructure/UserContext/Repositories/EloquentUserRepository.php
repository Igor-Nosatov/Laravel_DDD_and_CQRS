<?php

namespace App\Infrastructure\UserContext\Repositories;

use App\Domain\User\Entities\User;
use App\Domain\User\Enums\UserRole;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\{UserId, Email, UserName, HashedPassword};
use App\Infrastructure\Models\User as EloquentUser;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
        $eloquentUser = EloquentUser::updateOrCreate(
            ['id' => $user->id()->value()],
            [
                'name' => $user->name()->value(),
                'email' => $user->email()->value(),
                'password' => $user->password()->value(),
                'created_at' => $user->createdAt(),
                'updated_at' => $user->updatedAt()
            ]
        );

        $eloquentUser->assignRole($user->role()->value);
    }

    public function findById(UserId $id): ?User
    {
        $eloquentUser = EloquentUser::find($id->value());
        
        return $eloquentUser ? $this->toDomainEntity($eloquentUser) : null;
    }

    public function findByEmail(Email $email): ?User
    {
        $eloquentUser = EloquentUser::where('email', $email->value())->first();
        
        return $eloquentUser ? $this->toDomainEntity($eloquentUser) : null;
    }

    public function delete(UserId $id): void
    {
        EloquentUser::where('id', $id->value())->delete();
    }

    public function existsByEmail(Email $email): bool
    {
        return EloquentUser::where('email', $email->value())->exists();
    }

    private function toDomainEntity(EloquentUser $eloquentUser): User
    {
        $user = new User(
            new UserId($eloquentUser->id),
            new UserName($eloquentUser->name),
            new Email($eloquentUser->email),
            new HashedPassword($eloquentUser->password),
            UserRole::from($eloquentUser->roles->first()?->name ?? 'user'),
            $eloquentUser->created_at,
            $eloquentUser->updated_at
        );

        $user->setPermissions($eloquentUser->permissions());

        return $user;
    }
}