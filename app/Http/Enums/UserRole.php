<?php

namespace App\Http\Enums;

enum UserRole : string
{
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return match($this) {
            UserRole::Admin => 'Admin',
            UserRole::User => 'User',
        };
    }
}
