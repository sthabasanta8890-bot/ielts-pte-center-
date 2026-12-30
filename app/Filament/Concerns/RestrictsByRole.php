<?php

namespace App\Filament\Concerns;

/**
 * Administrators can use everything. Other staff only see the areas listed in $roles.
 */
trait RestrictsByRole
{
    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole('admin', ...static::$roles);
    }
}
