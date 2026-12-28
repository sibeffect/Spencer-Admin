<?php

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\CreateUser;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\EditUser;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\ListUsers;
use Sibeffect\SpencerAdmin\Tests\Fixtures\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = createAdmin(['name' => 'Admin']);
    actingAs($this->admin);
});

it('lists and filters users', function () {
    $user = createUser(['is_active' => false]);

    Livewire::test(ListUsers::class)
        ->assertCanSeeTableRecords([$this->admin, $user])
        ->filterTable('is_admin', true)
        ->assertCanSeeTableRecords([$this->admin])
        ->assertCanNotSeeTableRecords([$user])
        ->resetTableFilters()
        ->filterTable('is_active', false)
        ->assertCanSeeTableRecords([$user])
        ->assertCanNotSeeTableRecords([$this->admin]);
});

it('creates a user with a hashed password', function () {
    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
            'is_active' => false,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::query()->where('email', 'john@example.com')->sole();

    expect($user->is_admin)->toBeTrue()
        ->and($user->is_active)->toBeFalse()
        ->and(Hash::check('secret-password', $user->password))->toBeTrue();
});

it('validates the form', function () {
    Livewire::test(CreateUser::class)
        ->fillForm(['name' => '', 'email' => $this->admin->email, 'password' => ''])
        ->call('create')
        ->assertHasFormErrors(['name' => 'required', 'email' => 'unique', 'password' => 'required']);
});

it('updates a user and keeps the password when left blank', function () {
    $user = createUser();

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->fillForm(['name' => 'Renamed', 'is_admin' => true, 'is_active' => false])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();

    expect($user->name)->toBe('Renamed')
        ->and($user->is_admin)->toBeTrue()
        ->and($user->is_active)->toBeFalse()
        ->and(Hash::check('password', $user->password))->toBeTrue();
});

it('changes the password of another user', function () {
    $user = createUser();

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->fillForm(['password' => 'new-password'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

it('deletes another user', function () {
    $user = createUser();

    Livewire::test(EditUser::class, ['record' => $user->getKey()])
        ->callAction(DeleteAction::class);

    expect($user->fresh())->toBeNull();
});

it('ignores attempts to demote or deactivate yourself', function () {
    Livewire::test(EditUser::class, ['record' => $this->admin->getKey()])
        ->assertFormFieldDisabled('is_admin')
        ->assertFormFieldDisabled('is_active')
        ->assertFormFieldHidden('password')
        ->set('data.name', 'Still admin')
        ->set('data.is_admin', false)
        ->set('data.is_active', false)
        ->set('data.password', 'hijacked-password')
        ->call('save')
        ->assertHasNoFormErrors();

    $this->admin->refresh();

    expect($this->admin->name)->toBe('Still admin')
        ->and($this->admin->is_admin)->toBeTrue()
        ->and($this->admin->is_active)->toBeTrue()
        ->and(Hash::check('password', $this->admin->password))->toBeTrue();
});

it('does not offer to delete yourself', function () {
    Livewire::test(EditUser::class, ['record' => $this->admin->getKey()])
        ->assertActionHidden(DeleteAction::class);

    Livewire::test(ListUsers::class)
        ->assertActionHidden(TestAction::make(DeleteAction::class)->table($this->admin));
});

it('skips yourself in a bulk deletion', function () {
    $user = createUser();

    Livewire::test(ListUsers::class)
        ->selectTableRecords([$this->admin->getKey(), $user->getKey()])
        ->callAction(TestAction::make(DeleteBulkAction::class)->table()->bulk());

    expect($this->admin->fresh())->not->toBeNull()
        ->and($user->fresh())->toBeNull();
});
