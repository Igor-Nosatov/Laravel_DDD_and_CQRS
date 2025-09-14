<?php

namespace App\Domain\User\Enums;

enum UserRole: string
{
    case USER = 'user';
    case ADMIN = 'admin';
    case MANAGER = 'manager';

    public static function values(): array
    {
        return array_map(fn(self $role) => $role->value, self::cases());
    }
}
