<?php

namespace App\Filament\Concerns;

/**
 * Membatasi akses resource/page hanya untuk pengguna dengan role Admin.
 */
trait AdminOnlyAccess
{
    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }
}
