<?php

use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Pages\Login;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Sibeffect\SpencerAdmin\Database\Seeders\AdminSeeder;
use Sibeffect\SpencerAdmin\Tests\Fixtures\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\seed;

it('registers the panel', function () {
    $panel = Filament::getPanel('admin');

    expect($panel->getPath())->toBe('admin')
        ->and($panel->getBrandName())->toBe('Spencer Admin');
});

it('shows the public authentication pages', function (string $path) {
    get($path)->assertOk();
})->with(['/admin/login', '/admin/password-reset/request']);

it('redirects guests to the login page', function (string $path) {
    get($path)->assertRedirect('/admin/login');
})->with(['/admin', '/admin/users', '/admin/users/create', '/admin/profile']);

it('creates active, non-administrator users by default', function () {
    $user = createUser();

    expect($user->is_admin)->toBeFalse()->and($user->is_active)->toBeTrue();
});

it('does not allow admin access to be mass assigned', function () {
    expect((new User)->isFillable('is_admin'))->toBeFalse()
        ->and((new User)->isFillable('is_active'))->toBeFalse();
});

it('lets active administrators in', function (string $path) {
    actingAs(createAdmin())->get($path)->assertOk();
})->with(['/admin', '/admin/users', '/admin/users/create', '/admin/profile']);

it('forbids other users', function (array $attributes) {
    config()->set('app.env', 'local');

    actingAs(createUser($attributes))->get('/admin')->assertForbidden();
})->with([
    'non-administrator' => [['is_admin' => false]],
    'inactive administrator' => [['is_admin' => true, 'is_active' => false]],
]);

it('logs in the seeded administrator', function () {
    seed(AdminSeeder::class);
    seed(AdminSeeder::class);

    expect(User::query()->count())->toBe(1);

    Livewire::test(Login::class)
        ->fillForm(['email' => AdminSeeder::EMAIL, 'password' => AdminSeeder::PASSWORD])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs(User::query()->sole());
});

it('refuses to seed the test administrator in production', function () {
    app()->detectEnvironment(fn () => 'production');

    expect(fn () => (new AdminSeeder)->run())->toThrow(RuntimeException::class)
        ->and(User::query()->count())->toBe(0);
});

it('rejects logins', function (array $attributes, string $password) {
    $user = createUser($attributes);

    Livewire::test(Login::class)
        ->fillForm(['email' => $user->email, 'password' => $password])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
})->with([
    'wrong password' => [['is_admin' => true], 'wrong'],
    'non-administrator' => [['is_admin' => false], 'password'],
    'inactive administrator' => [['is_admin' => true, 'is_active' => false], 'password'],
]);

it('logs out', function () {
    actingAs(createAdmin());

    post('/admin/logout')->assertRedirect('/admin/login');

    $this->assertGuest();
});

it('sends password reset links to administrators only', function () {
    Notification::fake();
    $admin = createAdmin();
    $user = createUser();

    foreach ([$admin, $user] as $account) {
        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => $account->email])
            ->call('request');
    }

    Notification::assertSentTo($admin, ResetPassword::class);
    Notification::assertNotSentTo($user, ResetPassword::class);
});
