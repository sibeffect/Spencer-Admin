<?php

namespace Sibeffect\SpencerAdmin\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\Attributes\WithMigration;
use Orchestra\Testbench\TestCase as Orchestra;
use Sibeffect\SpencerAdmin\SpencerAdminServiceProvider;
use Sibeffect\SpencerAdmin\Tests\Fixtures\User;

#[WithMigration]
class TestCase extends Orchestra
{
    use RefreshDatabase;

    /** Loads Filament and Livewire the way an application does. */
    protected $enablesPackageDiscoveries = true;

    protected function getPackageProviders($app): array
    {
        return [
            SpencerAdminServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set([
            'app.key' => 'base64:'.base64_encode(str_repeat('a', 32)),
            'database.default' => 'testing',
            'auth.providers.users.model' => User::class,
            'spencer-admin.user_model' => User::class,
        ]);
    }
}
