<?php

namespace App;

enum UserRole: string
{
    case Dispatcher = 'dispatcher';
    case Master     = 'master';

    /**
     * Get all possible string values for database enum.
     *
     * @return array<int,string>
     */
    public static function values(): array
    {
        return array_map(fn(self $role) => $role->value, self::cases());
    }
}
