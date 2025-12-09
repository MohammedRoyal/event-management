<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';


public static function getValue(UserRole $role): string
{
    return $role->value;
}
}