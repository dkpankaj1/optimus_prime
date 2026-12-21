<?php

namespace App;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::User => 'Member',
        };
    }
}
