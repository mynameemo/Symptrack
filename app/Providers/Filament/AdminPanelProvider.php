<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\LatestSymptomLogs;
use App\Filament\Widgets\SeverityTrendChart;
use App\Filament\Widgets\SymptrackStatsOverview;
use App\Filament\Widgets\TopSymptomsChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('SympTrack Admin')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            // Match the public site's teal / gold / ink palette.
            ->colors([
                // Hand-tuned scales (Color::hex() keeps only the hue and washes the teal out to cyan).
                'primary' => [
                    50 => '#effafa', 100 => '#d5f2f2', 200 => '#aee4e5', 300 => '#77cfd1',
                    400 => '#3fb2b6', 500 => '#14a0a5', 600 => '#0d7377', 700 => '#0b6265',
                    800 => '#0a5457', 900 => '#0b4548', 950 => '#04292b',
                ],
                'warning' => [
                    50 => '#fdf8ef', 100 => '#fdf3e3', 200 => '#f6e2bd', 300 => '#edcb8e',
                    400 => '#e2b062', 500 => '#d6a24a', 600 => '#c9943a', 700 => '#a87628',
                    800 => '#885e24', 900 => '#6f4d21', 950 => '#3d280f',
                ],
                'gray'    => Color::Slate,
                'danger'  => Color::Rose,
                'success' => Color::Emerald,
                'info'    => Color::Sky,
            ])
            ->font('DM Sans')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->maxContentWidth(Width::Full)
            ->unsavedChangesAlerts()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->navigationGroups([
                NavigationGroup::make('Health Tracking')
                    ->icon(Heroicon::OutlinedHeart),
                NavigationGroup::make('Health Library')
                    ->icon(Heroicon::OutlinedBookOpen),
                NavigationGroup::make('Website Content')
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->collapsed(),
                NavigationGroup::make('Contact & Inbox')
                    ->icon(Heroicon::OutlinedInbox)
                    ->collapsed(),
                NavigationGroup::make('Administration')
                    ->icon(Heroicon::OutlinedShieldCheck),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('@include("filament.theme")'),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                SymptrackStatsOverview::class,
                SeverityTrendChart::class,
                TopSymptomsChart::class,
                LatestSymptomLogs::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
