<?php

namespace Sibeffect\SpencerAdmin\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Creates a test administrator with publicly known credentials.
 */
class AdminSeeder extends Seeder
{
    public const string EMAIL = 'admin@spencer.test';

    public const string PASSWORD = 'password';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('The test administrator can only be seeded in the local and testing environments.');
        }

        /** @var class-string<Model> $model */
        $model = config('spencer-admin.user_model');

        $model::query()->firstOrNew(['email' => self::EMAIL])->forceFill([
            'name' => 'Admin',
            'password' => Hash::make(self::PASSWORD),
            'email_verified_at' => now(),
            'is_admin' => true,
            'is_active' => true,
        ])->save();
    }
}
