<?php

namespace Sibeffect\SpencerAdmin\Concerns;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;

/**
 * Use on a User model that implements FilamentUser.
 *
 * The columns are deliberately not fillable, so that a public form of the
 * application can never grant administrator access through mass assignment.
 *
 * @property bool $is_admin
 * @property bool $is_active
 *
 * @phpstan-require-extends Model
 *
 * @phpstan-require-implements FilamentUser
 */
trait HasAdminAccess
{
    public function initializeHasAdminAccess(): void
    {
        $this->mergeCasts([
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ]);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin && $this->is_active;
    }
}
