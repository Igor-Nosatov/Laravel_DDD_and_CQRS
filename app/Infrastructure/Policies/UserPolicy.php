<?php

namespace App\Infrastructure\Policies;

use App\Infrastructure\Models\User;

class UserPolicy
{
    public function update(User $authUser, User $targetUser): bool
    {
        return $authUser->hasPermission('edit_user') || $authUser->id === $targetUser->id;
    }

    public function delete(User $authUser, User $targetUser): bool
    {
        return $authUser->hasPermission('delete_user');
    }
}
