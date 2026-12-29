<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\LatestPpdbWidget;
use App\Filament\Widgets\PpdbChartWidget;
use App\Filament\Widgets\SchoolActionWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $primaryColor = rescue(function () {
            $val = \App\Models\SiteSetting::where('key', 'admin_theme_color')->value('value') ?? 'Emerald';
            return match ($val) {
                'Teal' => Color::Teal,
                'Blue' => Color::Blue,
                'Indigo' => Color::Indigo,
                'Amber' => Color::Amber,
                'Cyan' => Color::Cyan,
                'Violet' => Color::Violet,
                'Rose' => Color::Rose,
                default => Color::Emerald,
            };
        }, Color::Emerald, false);

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('MTs Ma\'arif NU 01 Sidareja')
            ->brandLogo(fn () => view('filament.components.brand'))
            ->font('Plus Jakarta Sans')
            ->favicon(asset('images/logo.jpg'))
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->colors([
                'primary' => $primaryColor,
                'gray' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.hooks.theme-contrast-fix')
            )
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('PPDB Online')
                    ->icon('heroicon-o-academic-cap')
                    ->collapsed(false),
                NavigationGroup::make()
                    ->label('Konten & Publikasi')
                    ->icon('heroicon-o-newspaper')
                    ->collapsed(false),
                NavigationGroup::make()
                    ->label('Profil Madrasah')
                    ->icon('heroicon-o-building-library')
                    ->collapsed(false),
                NavigationGroup::make()
                    ->label('Pusat Informasi & Unduhan')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->collapsed(true),
                NavigationGroup::make()
                    ->label('Pengaturan')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(true),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                SchoolActionWidget::class,
                StatsOverviewWidget::class,
                PpdbChartWidget::class,
                LatestPpdbWidget::class,
                Widgets\AccountWidget::class,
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
