<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\KasirMulaiTransaksi;
use App\Filament\Widgets\KasirStatsOverview;
use App\Filament\Widgets\KasirTransaksiHariIni;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use App\Filament\Pages\Profile;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\HtmlString;
use Filament\View\PanelsRenderHook;

class PetugasPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('petugas')
            ->path('petugas')

            ->renderHook(
            PanelsRenderHook::PAGE_HEADER_HEADING_AFTER,
            fn (): HtmlString => request()->routeIs('filament.petugas.pages.dashboard')
        ? new HtmlString(
            '<div style="margin-top: 6px;">
                <p style="
                    color: #6b7280 !important;
                    font-size: 16px !important;
                    font-weight: 400 !important;
                    line-height: 24px !important;
                    margin: 0 !important;
                ">
                    Selamat datang, Petugas. Silakan mulai melayani transaksi penyeberangan hari ini.
                </p>
            </div>'
        )
        : new HtmlString(''),
    )

     ->brandName(
    new HtmlString(
        '<div style="
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        ">
            <img
                src="' . asset('images/logo-qripaa.png') . '"
                alt="QRIPA"
                style="
                    width: 42px;
                    height: 42px;
                    object-fit: contain;
                    display: block;
                "
            >
            <span style="
                font-size: 20px;
                font-weight: 700;
                color: #111827;
            ">
                QRIPA
            </span>
        </div>'
    )
)

            ->viteTheme('resources/css/filament/admin/theme.css')

            ->colors([
                'primary' => Color::Amber,
            ])

            ->discoverResources(
                in: app_path('Filament/Petugas/Resources'),
                for: 'App\Filament\Petugas\Resources'
            )

            ->discoverPages(
                in: app_path('Filament/Petugas/Pages'),
                for: 'App\Filament\Petugas\Pages'
            )

            ->pages([
                Dashboard::class,
                Profile::class,
            ])

            ->userMenuItems([
                'profile' => \Filament\Navigation\MenuItem::make()
                    ->label('Profil')
                    ->icon('heroicon-o-user-circle')
                    ->url(fn (): string => Profile::getUrl()),
            ])

            ->widgets([
                KasirStatsOverview::class,
                KasirMulaiTransaksi::class,
                KasirTransaksiHariIni::class,
            ])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}