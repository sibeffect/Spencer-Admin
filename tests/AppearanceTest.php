<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\File;
use Sibeffect\SpencerAdmin\AdminPanelProvider;

function panelWith(array $config): Panel
{
    config()->set($config);

    return (new AdminPanelProvider(app()))->panel(Panel::make());
}

it('keeps the default Filament appearance', function () {
    $panel = Filament::getPanel('admin');

    expect($panel->getBrandName())->toBe('Spencer Admin')
        ->and($panel->getBrandLogo())->toBeNull()
        ->and($panel->getViteTheme())->toBeNull()
        ->and($panel->getColors())->not->toHaveKey('primary');
});

it('can be customized by the application', function () {
    $panel = panelWith([
        'spencer-admin.brand_name' => 'My Company',
        'spencer-admin.brand_logo' => 'images/logo.svg',
        'spencer-admin.primary_color' => '#2563eb',
        'spencer-admin.theme' => 'resources/css/filament/admin/theme.css',
    ]);

    expect($panel->getBrandName())->toBe('My Company')
        ->and($panel->getBrandLogo())->toBe(asset('images/logo.svg'))
        ->and($panel->getColors())->toMatchArray(['primary' => '#2563eb'])
        ->and($panel->getViteTheme())->toBe('resources/css/filament/admin/theme.css');
});

it('publishes the theme into the application', function () {
    $path = resource_path('css/filament/admin/theme.css');
    File::delete($path);

    $this->artisan('vendor:publish', ['--tag' => 'spencer-admin-theme'])->assertSuccessful();

    expect($path)->toBeFile();
    File::delete($path);
});
