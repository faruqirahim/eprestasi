<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Support\HtmlString;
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
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->brandName('e-Prestasi')
            ->brandLogo(fn () => view('filament.components.brand-logo'))
            ->brandLogoHeight('2.6rem')
            ->favicon(asset('img/management.png'))
            ->font('Plus Jakarta Sans')
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Slate,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'info' => Color::Sky,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->spa()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldKeyBindingSuffix()
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.components.guided-tour-modal')
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    ' . (function () {
                        $manifestPath = public_path('build/manifest.json');
                        if (file_exists($manifestPath)) {
                            $manifest = json_decode(file_get_contents($manifestPath), true);
                            $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
                            if ($cssFile) {
                                return '<link rel="stylesheet" href="' . asset('build/' . $cssFile) . '">';
                            }
                        }
                        return '';
                    })() . '
                    <link rel="stylesheet" href="' . asset('css/filament-custom.css') . '?v=' . (file_exists(public_path('css/filament-custom.css')) ? filemtime(public_path('css/filament-custom.css')) : time()) . '">
                    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
                ')
            )
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn (): HtmlString => new HtmlString('
                    <link rel="icon" type="image/png" href="' . asset('img/management.png') . '">
                    <link rel="apple-touch-icon" href="' . asset('img/management.png') . '">
                    <script>
                        (function() {
                            const origFetch = window.fetch;
                            window.fetch = function(url, options) {
                                if (typeof url === "string" && url.startsWith("/livewire/")) {
                                    const match = window.location.pathname.match(/^(.*\/public)/);
                                    if (match) {
                                        url = match[1] + url;
                                    }
                                }
                                return origFetch.call(this, url, options);
                            };
                        })();
                    </script>
                ')
            )
            ->navigationGroups([
                'Penilaian Prestasi (LNPT)',
                'Persidangan PPSM & APC',
                'Pengurusan Perkhidmatan',
                'Laporan & Cetakan Rasmi',
                'Data Kawalan (Rujukan)',
                'Pentadbiran Sistem',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\PrestasiChart::class,
                \App\Filament\Widgets\TrendPrestasiChart::class,
                \App\Filament\Widgets\SisihanPenilaiChart::class,
                \App\Filament\Widgets\DemografiJantinaChart::class,
                \App\Filament\Widgets\KuotaApcWidget::class,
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
