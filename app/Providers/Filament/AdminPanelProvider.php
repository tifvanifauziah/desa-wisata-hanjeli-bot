<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('HanjeliHub')
            ->login()

            ->colors([
                'primary' => Color::hex('#164F32'),
                'success' => Color::hex('#D9EACF'),
                'gray' => Color::hex('#FAF6E9'),
            ])


->renderHook(
    PanelsRenderHook::HEAD_END,
    fn (): string => '
        <style>
            /* Latar utama */
            .fi-body,
            .fi-main,
            .fi-main-ctn {
                background-color: #FAF6E9 !important;
            }

            /* Sidebar hijau */
            .fi-sidebar,
            .fi-sidebar-header {
                background-color: #337b55 !important;
            }

            /* Tulisan sidebar */
            .fi-sidebar .fi-sidebar-item-label,
            .fi-sidebar .fi-sidebar-group-label {
                color: #FFFFFF !important;
            }

            /* Menu aktif */
            .fi-sidebar .fi-active > a {
                background-color: #3D7956 !important;
            }

            /* Topbar */
            .fi-topbar {
                background-color: #FFFFFF !important;
            }

            /* Kartu dan tabel */
            .fi-section,
            .fi-ta-ctn,
            .fi-wi-stats-overview-stat {
                background-color: #FFFFFF !important;
                border-radius: 12px !important;
            }

            /* Judul halaman */
            .fi-header-heading {
                color: #286344 !important;
            }
        </style>
    ',
)


            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
