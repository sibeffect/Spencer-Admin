<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Sibeffect\SpencerAdmin\Pages\CompanySettings;
use Sibeffect\SpencerCore\Facades\CompanySettings as Settings;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    $migrations = __DIR__.'/../vendor/sibeffect/spencer-core/database/migrations/';
    (include $migrations.'create_company_settings_table.php.stub')->up();
    (include $migrations.'add_legal_name_and_address_complement_to_company_settings_table.php.stub')->up();

    Storage::fake('public');
});

it('is reserved to administrators', function () {
    get('/admin/company-settings')->assertRedirect('/admin/login');
    actingAs(createUser())->get('/admin/company-settings')->assertForbidden();
    actingAs(createAdmin())->get('/admin/company-settings')->assertOk();
});

it('is filled from the config until settings are saved', function () {
    actingAs(createAdmin());
    config()->set('company.name', 'From config');

    Livewire::test(CompanySettings::class)->assertFormSet(['name' => 'From config']);

    Settings::update(['name' => 'From database']);

    Livewire::test(CompanySettings::class)->assertFormSet(['name' => 'From database', 'email' => null]);
});

it('saves every setting', function () {
    actingAs(createAdmin());

    $data = [
        'name' => 'Sibeffect',
        'legal_name' => 'Sibeffect SAS',
        'email' => 'contact@example.com',
        'phone' => '+590 690 00 00 00',
        'website' => 'https://example.com',
        'address' => '1 rue de la Paix',
        'address_complement' => 'Bâtiment B',
        'postal_code' => '97122',
        'city' => 'Baie-Mahault',
        'country' => 'Guadeloupe',
    ];

    Livewire::test(CompanySettings::class)
        ->fillForm([...$data, 'logo' => UploadedFile::fake()->image('logo.png')])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect(Settings::all())->toMatchArray($data)
        ->and(Settings::getLogo())->toStartWith('company/');
    Storage::disk('public')->assertExists(Settings::getLogo());
});

it('keeps the logo when other settings change', function () {
    actingAs(createAdmin());
    Storage::disk('public')->put('company/logo.png', 'image');
    Settings::update(['name' => 'Sibeffect', 'logo' => 'company/logo.png']);

    Livewire::test(CompanySettings::class)
        ->fillForm(['name' => 'Renamed'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Settings::getName())->toBe('Renamed')
        ->and(Settings::getLogo())->toBe('company/logo.png');
});

it('validates the settings', function () {
    actingAs(createAdmin());

    Livewire::test(CompanySettings::class)
        ->fillForm(['name' => '', 'email' => 'invalid', 'website' => 'invalid'])
        ->call('save')
        ->assertHasFormErrors(['name' => 'required', 'email' => 'email', 'website' => 'url']);

    Livewire::test(CompanySettings::class)
        ->fillForm(['name' => 'Sibeffect', 'logo' => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml')])
        ->call('save')
        ->assertHasFormErrors(['logo']);
});
