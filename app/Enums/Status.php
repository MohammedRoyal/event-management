<?php

namespace App\Enums;

enum Status: int
{
    case Pending = 0;
    case Confirmed = 1;
    case Cancelled = 2;
    public static function getValue(Status $status): int
    {
        return $status->value;
    }
}