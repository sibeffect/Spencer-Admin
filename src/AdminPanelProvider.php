<?php

namespace Sibeffect\SpencerAdmin;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName(config('spencer-admin.brand_name'))
            ->brandLogo(fn (): ?string => filled($logo = config('spencer-admin.brand_logo')) ? asset($logo) : null)
            ->login()
            ->passwordReset()
            ->profile()
            ->discoverResources(in: __DIR__.'/Resources', for: __NAMESPACE__.'\\Resources')
            ->discoverPages(in: __DIR__.'/Pages', for: __NAMESPACE__.'\\Pages')
            ->discoverWidgets(in: __DIR__.'/Widgets', for: __NAMESPACE__.'\\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);

        if (filled($color = config('spencer-admin.primary_color'))) {
            $panel->colors(['primary' => $color]);
        }

        if (filled($theme = config('spencer-admin.theme'))) {
            $panel->viteTheme($theme);
        }

        return $panel;
    }
}
