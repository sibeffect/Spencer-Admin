<?php

use Filament\Widgets\AccountWidget;
use Livewire\Livewire;
use Sibeffect\SpencerAdmin\Widgets\UserStatsWidget;

use function Pest\Laravel\actingAs;

it('welcomes the administrator and shows the navigation', function () {
    actingAs(createAdmin(['name' => 'Marie']))
        ->get('/admin')
        ->assertOk()
        ->assertSeeLivewire(AccountWidget::class)
        ->assertSeeLivewire(UserStatsWidget::class)
        ->assertSee('Marie')
        ->assertSee('/admin/users');
});

it('counts users from the database', function () {
    actingAs(createAdmin());
    createAdmin();
    createUser();
    createUser();
    createUser(['is_active' => false]);

    Livewire::test(UserStatsWidget::class)
        ->assertSeeInOrder(['Users', '5', 'Administrators', '2', 'Active accounts', '4']);
});
