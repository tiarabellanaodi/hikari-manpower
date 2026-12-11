<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Daftar nilai role yang tersedia.
     */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_HR = 'hr';

    /**
     * Cast atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Membatasi akses panel admin Filament hanya untuk Admin dan HR.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() || $this->isHr();
    }

    /**
     * Cek apakah pengguna berperan sebagai Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Cek apakah pengguna berperan sebagai HR.
     */
    public function isHr(): bool
    {
        return $this->role === self::ROLE_HR;
    }

    /**
     * Relasi nilai SAW yang diinput oleh pengguna ini.
     */
    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'scored_by');
    }
}
