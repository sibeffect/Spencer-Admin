<?php

namespace Sibeffect\SpencerAdmin\Tests\Fixtures;

use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Sibeffect\SpencerAdmin\Concerns\HasAdminAccess;

/**
 * Mirrors the default Laravel User model.
 */
class User extends Authenticatable implements FilamentUser
{
    use HasAdminAccess, Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
