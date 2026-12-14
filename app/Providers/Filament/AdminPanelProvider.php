<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Filament\Navigation\NavigationGroup;
use Filament\View\PanelsRenderHook;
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
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->darkMode(false)
            ->login(Login::class)
            ->brandLogo(fn () => view('filament.components.brand'))
            ->brandLogoHeight('45px')

            ->navigationGroups([
                NavigationGroup::make()->label('Master Data'),
                NavigationGroup::make()->label('Master Data Wisata'),
                NavigationGroup::make()->label('Master Data SDGs'),
                NavigationGroup::make()->label('Operasional Wisata'),
                NavigationGroup::make()->label('Transaksi Wisata'),
                NavigationGroup::make()->label('Monitoring dan Evaluasi SDGs'),
            ])

            // =====================================
            // WARNA UTAMA HIJAU HANJELI
            // =====================================

            ->colors([
                'primary' => [
                    50 => '#F3F8EE',
                    100 => '#E5EFD9',
                    200 => '#CFE2BC',
                    300 => '#B5D294',
                    400 => '#91B96B',
                    500 => '#6F9F45',
                    600 => '#5E893A',
                    700 => '#4B6D30',
                    800 => '#3D572A',
                    900 => '#344A26',
                    950 => '#1B2814',
                ],
            ])

            // NOTIFIKASI PEMBAYARAN DI SEBELAH KIRI SEARCH BAR
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn () => view('filament.components.payment-notification')
            )

            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '
                    <style>

                        :root {
                            --hanjeli-green: #6F9F45;
                            --hanjeli-green-dark: #4B6D30;
                            --hanjeli-green-deep: #344A26;
                            --hanjeli-green-light: #F3F8EE;
                            --hanjeli-green-soft: #E5EFD9;
                            --hanjeli-border: #DCE8D2;
                            --hanjeli-background: #F5F8F1;
                        }

                        /* =====================================
                           SIDEBAR HIJAU TEAL
                        ===================================== */

                        .fi-sidebar,
                        .fi-sidebar-header,
                        .fi-sidebar-nav {
                            background: linear-gradient(
                                180deg,
                                #2D9186 0%,
                                #278A7F 45%,
                                #20776F 100%
                            ) !important;
                        }

                        /* JUDUL GRUP MENU */

                        .fi-sidebar-group-label {
                            color: #E5F5F2 !important;
                            font-weight: 700 !important;
                        }

                        /* TULISAN DAN IKON MENU */

                        .fi-sidebar-item-label,
                        .fi-sidebar-item-icon {
                            color: #FFFFFF !important;
                        }

                        /* MENU AKTIF */

                        .fi-sidebar-item.fi-active > a,
                        .fi-sidebar-item.fi-active > button,
                        .fi-sidebar-item > a.fi-active,
                        .fi-sidebar-item > a[aria-current="page"],
                        .fi-sidebar-item > button[aria-current="page"] {
                            background: #1E6F68 !important;
                            background-color: #1E6F68 !important;
                            background-image: none !important;
                            border-radius: 8px !important;
                        }

                        .fi-sidebar-item.fi-active,
                        .fi-sidebar-item:has(> a[aria-current="page"]) {
                            background: transparent !important;
                        }

                        /* HOVER MENU */

                        .fi-sidebar-item > a:hover,
                        .fi-sidebar-item > button:hover {
                            background-color: #238078 !important;
                        }

                        .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                        .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
                            color: #FFFFFF !important;
                        }

                        /* ANIMASI MENU */

                        .fi-sidebar-item a,
                        .fi-sidebar-item button,
                        .fi-sidebar-item-button {
                            transition: scale 0.2s ease !important;
                        }

                        .fi-sidebar-item a:hover,
                        .fi-sidebar-item button:hover,
                        .fi-sidebar-item-button:hover {
                            scale: 1.06 !important;
                        }

                        /* =====================================
                           HEADER
                        ===================================== */

                        .fi-topbar {
                            background-color: #FFFFFF !important;
                            border-bottom: 1px solid var(--hanjeli-border) !important;
                        }

                        /* =====================================
                           ANIMASI HOVER TOMBOL AKSI
                        ===================================== */

                        .fi-btn,
                        .fi-btn button,
                        button.fi-btn,
                        a.fi-btn {
                            transition: scale 0.2s ease, box-shadow 0.2s ease !important;
                        }

                        .fi-btn:hover,
                        button.fi-btn:hover,
                        a.fi-btn:hover {
                            scale: 1.06 !important;
                            box-shadow: 0 4px 12px rgba(111, 159, 69, 0.18) !important;
                        }

                        /* =====================================
                           ANIMASI BANNER
                        ===================================== */

                        .fi-page [style*="linear-gradient"] {
                            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
                        }

                        .fi-page [style*="linear-gradient"]:hover {
                            transform: scale(1.02) !important;
                            box-shadow: 0 8px 22px rgba(111, 159, 69, 0.22) !important;
                        }

                        /* =====================================
                           ANIMASI KARTU STATISTIK
                        ===================================== */

                        .fi-wi-stats-overview-stat {
                            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
                        }

                        .fi-wi-stats-overview-stat:hover {
                            transform: scale(1.04) !important;
                            box-shadow: 0 8px 20px rgba(111, 159, 69, 0.15) !important;
                        }

                        /* =====================================
                           ANIMASI GRAFIK
                        ===================================== */

                        .fi-wi-chart {
                            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
                        }

                        .fi-wi-chart:hover {
                            transform: scale(1.02) !important;
                            box-shadow: 0 8px 20px rgba(111, 159, 69, 0.15) !important;
                        }

                        /* =====================================
                           STYLE DASAR SEMUA TABEL
                        ===================================== */

                        .pemesanan-table,
                        .users-table,
                        .pihak-penerima-table,
                        .paket-wisata-table,
                        .layanan-table,
                        .indikator-sdgs-table,
                        .rekening-table,
                        .jadwal-kunjungan-table,
                        .wisatawan-table,
                        .pengukuran-sdgs-table,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) {
                            width: 100% !important;
                            max-width: none !important;
                        }

                        .pemesanan-table .fi-ta-ctn,
                        .pemesanan-table .fi-ta-content,
                        .users-table .fi-ta-ctn,
                        .users-table .fi-ta-content,
                        .pihak-penerima-table .fi-ta-ctn,
                        .pihak-penerima-table .fi-ta-content,
                        .paket-wisata-table .fi-ta-ctn,
                        .paket-wisata-table .fi-ta-content,
                        .layanan-table .fi-ta-ctn,
                        .layanan-table .fi-ta-content,
                        .indikator-sdgs-table .fi-ta-ctn,
                        .indikator-sdgs-table .fi-ta-content,
                        .rekening-table .fi-ta-ctn,
                        .rekening-table .fi-ta-content,
                        .jadwal-kunjungan-table .fi-ta-ctn,
                        .jadwal-kunjungan-table .fi-ta-content,
                        .wisatawan-table .fi-ta-ctn,
                        .wisatawan-table .fi-ta-content,
                        .pengukuran-sdgs-table .fi-ta-ctn,
                        .pengukuran-sdgs-table .fi-ta-content,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-ctn,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-content {
                            width: 100% !important;
                            max-width: none !important;
                        }

                        /* =====================================
                           MEMPERLEBAR HALAMAN TABEL
                        ===================================== */

                        body:has(.pemesanan-table) .fi-page,
                        body:has(.users-table) .fi-page,
                        body:has(.pihak-penerima-table) .fi-page,
                        body:has(.paket-wisata-table) .fi-page,
                        body:has(.layanan-table) .fi-page,
                        body:has(.indikator-sdgs-table) .fi-page,
                        body:has(.rekening-table) .fi-page,
                        body:has(.jadwal-kunjungan-table) .fi-page,
                        body:has(.wisatawan-table) .fi-page,
                        body:has(.pengukuran-sdgs-table) .fi-page,
                        body:has(:is(.pembayaran-table, .pembagian-pendapatan-table)) .fi-page {
                            width: 100% !important;
                            max-width: none !important;
                        }

                        body:has(.pemesanan-table) .fi-page-content,
                        body:has(.users-table) .fi-page-content,
                        body:has(.pihak-penerima-table) .fi-page-content,
                        body:has(.paket-wisata-table) .fi-page-content,
                        body:has(.layanan-table) .fi-page-content,
                        body:has(.indikator-sdgs-table) .fi-page-content,
                        body:has(.rekening-table) .fi-page-content,
                        body:has(.jadwal-kunjungan-table) .fi-page-content,
                        body:has(.wisatawan-table) .fi-page-content,
                        body:has(.pengukuran-sdgs-table) .fi-page-content,
                        body:has(:is(.pembayaran-table, .pembagian-pendapatan-table)) .fi-page-content {
                            width: 100% !important;
                            max-width: none !important;
                        }

                        /* =====================================
                           HEADER KOLOM TABEL TEAL
                        ===================================== */

                        .pemesanan-table thead,
                        .pemesanan-table thead tr,
                        .pemesanan-table thead th,
                        .pemesanan-table .fi-ta-header-cell,

                        .users-table thead,
                        .users-table thead tr,
                        .users-table thead th,
                        .users-table .fi-ta-header-cell,

                        .pihak-penerima-table thead,
                        .pihak-penerima-table thead tr,
                        .pihak-penerima-table thead th,
                        .pihak-penerima-table .fi-ta-header-cell,

                        .paket-wisata-table thead,
                        .paket-wisata-table thead tr,
                        .paket-wisata-table thead th,
                        .paket-wisata-table .fi-ta-header-cell,

                        .layanan-table thead,
                        .layanan-table thead tr,
                        .layanan-table thead th,
                        .layanan-table .fi-ta-header-cell,

                        .indikator-sdgs-table thead,
                        .indikator-sdgs-table thead tr,
                        .indikator-sdgs-table thead th,
                        .indikator-sdgs-table .fi-ta-header-cell,

                        .rekening-table thead,
                        .rekening-table thead tr,
                        .rekening-table thead th,
                        .rekening-table .fi-ta-header-cell,

                        .jadwal-kunjungan-table thead,
                        .jadwal-kunjungan-table thead tr,
                        .jadwal-kunjungan-table thead th,
                        .jadwal-kunjungan-table .fi-ta-header-cell,

                        .wisatawan-table thead,
                        .wisatawan-table thead tr,
                        .wisatawan-table thead th,
                        .wisatawan-table .fi-ta-header-cell,

                        .pengukuran-sdgs-table thead,
                        .pengukuran-sdgs-table thead tr,
                        .pengukuran-sdgs-table thead th,
                        .pengukuran-sdgs-table .fi-ta-header-cell,

                        :is(.pembayaran-table, .pembagian-pendapatan-table) thead,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) thead tr,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) thead th,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-header-cell {
                            background-color: #278A7F !important;
                            border-color: #20776F !important;
                        }

                        /* =====================================
                           TEKS HEADER PUTIH
                        ===================================== */

                        .pemesanan-table thead th,
                        .pemesanan-table thead th *,
                        .pemesanan-table .fi-ta-header-cell,
                        .pemesanan-table .fi-ta-header-cell *,

                        .users-table thead th,
                        .users-table thead th *,
                        .users-table .fi-ta-header-cell,
                        .users-table .fi-ta-header-cell *,

                        .pihak-penerima-table thead th,
                        .pihak-penerima-table thead th *,
                        .pihak-penerima-table .fi-ta-header-cell,
                        .pihak-penerima-table .fi-ta-header-cell *,

                        .paket-wisata-table thead th,
                        .paket-wisata-table thead th *,
                        .paket-wisata-table .fi-ta-header-cell,
                        .paket-wisata-table .fi-ta-header-cell *,

                        .layanan-table thead th,
                        .layanan-table thead th *,
                        .layanan-table .fi-ta-header-cell,
                        .layanan-table .fi-ta-header-cell *,

                        .indikator-sdgs-table thead th,
                        .indikator-sdgs-table thead th *,
                        .indikator-sdgs-table .fi-ta-header-cell,
                        .indikator-sdgs-table .fi-ta-header-cell *,

                        .rekening-table thead th,
                        .rekening-table thead th *,
                        .rekening-table .fi-ta-header-cell,
                        .rekening-table .fi-ta-header-cell *,

                        .jadwal-kunjungan-table thead th,
                        .jadwal-kunjungan-table thead th *,
                        .jadwal-kunjungan-table .fi-ta-header-cell,
                        .jadwal-kunjungan-table .fi-ta-header-cell *,

                        .wisatawan-table thead th,
                        .wisatawan-table thead th *,
                        .wisatawan-table .fi-ta-header-cell,
                        .wisatawan-table .fi-ta-header-cell *,

                        .pengukuran-sdgs-table thead th,
                        .pengukuran-sdgs-table thead th *,
                        .pengukuran-sdgs-table .fi-ta-header-cell,
                        .pengukuran-sdgs-table .fi-ta-header-cell *,

                        :is(.pembayaran-table, .pembagian-pendapatan-table) thead th,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) thead th *,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-header-cell,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-header-cell * {
                            color: #FFFFFF !important;
                            font-weight: 600 !important;
                        }

                        /* =====================================
                           HILANGKAN HEADER KOSONG
                        ===================================== */

                        .pemesanan-table .fi-ta-header,
                        .users-table .fi-ta-header,
                        .pihak-penerima-table .fi-ta-header,
                        .paket-wisata-table .fi-ta-header,
                        .layanan-table .fi-ta-header,
                        .indikator-sdgs-table .fi-ta-header,
                        .rekening-table .fi-ta-header,
                        .jadwal-kunjungan-table .fi-ta-header,
                        .wisatawan-table .fi-ta-header,
                        .pengukuran-sdgs-table .fi-ta-header,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-header {
                            background: transparent !important;
                            border: none !important;
                            box-shadow: none !important;
                        }

                        /* =====================================
                           WARNA DASAR BARIS DATA
                        ===================================== */

                        .pemesanan-table .fi-ta-row,
                        .users-table .fi-ta-row,
                        .pihak-penerima-table .fi-ta-row,
                        .paket-wisata-table .fi-ta-row,
                        .layanan-table .fi-ta-row,
                        .indikator-sdgs-table .fi-ta-row,
                        .rekening-table .fi-ta-row,
                        .jadwal-kunjungan-table .fi-ta-row,
                        .wisatawan-table .fi-ta-row,
                        .pengukuran-sdgs-table .fi-ta-row,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-row {
                            background-color: #FFFFFF !important;
                            transition: background-color 0.2s ease;
                        }

                        /* =====================================
                           BARIS SELANG-SELING HIJAU MUDA
                        ===================================== */

                        .pemesanan-table .fi-ta-row:nth-child(even),
                        .users-table .fi-ta-row:nth-child(even),
                        .pihak-penerima-table .fi-ta-row:nth-child(even),
                        .paket-wisata-table .fi-ta-row:nth-child(even),
                        .layanan-table .fi-ta-row:nth-child(even),
                        .indikator-sdgs-table .fi-ta-row:nth-child(even),
                        .rekening-table .fi-ta-row:nth-child(even),
                        .jadwal-kunjungan-table .fi-ta-row:nth-child(even),
                        .wisatawan-table .fi-ta-row:nth-child(even),
                        .pengukuran-sdgs-table .fi-ta-row:nth-child(even),
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-row:nth-child(even) {
                            background-color: #F3F8EE !important;
                        }

                        /* =====================================
                           HOVER BARIS DATA
                        ===================================== */

                        .pemesanan-table .fi-ta-row:hover,
                        .users-table .fi-ta-row:hover,
                        .pihak-penerima-table .fi-ta-row:hover,
                        .paket-wisata-table .fi-ta-row:hover,
                        .layanan-table .fi-ta-row:hover,
                        .indikator-sdgs-table .fi-ta-row:hover,
                        .rekening-table .fi-ta-row:hover,
                        .jadwal-kunjungan-table .fi-ta-row:hover,
                        .wisatawan-table .fi-ta-row:hover,
                        .pengukuran-sdgs-table .fi-ta-row:hover,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-row:hover {
                            background-color: #E5EFD9 !important;
                        }

                        /* =====================================
                           BORDER TABEL
                        ===================================== */

                        .pemesanan-table .fi-ta-cell,
                        .users-table .fi-ta-cell,
                        .pihak-penerima-table .fi-ta-cell,
                        .paket-wisata-table .fi-ta-cell,
                        .layanan-table .fi-ta-cell,
                        .indikator-sdgs-table .fi-ta-cell,
                        .rekening-table .fi-ta-cell,
                        .jadwal-kunjungan-table .fi-ta-cell,
                        .wisatawan-table .fi-ta-cell,
                        .pengukuran-sdgs-table .fi-ta-cell,
                        :is(.pembayaran-table, .pembagian-pendapatan-table) .fi-ta-cell {
                            border-color: #DCE8D2 !important;
                        }

                        /* =====================================
                           BACKGROUND UTAMA HIJAU MUDA
                        ===================================== */

                        html,
                        body,
                        .fi-body,
                        .fi-layout {
                            background-color: #F5F8F1 !important;
                        }

                        .fi-main {
                            position: relative;
                            isolation: isolate;
                            background-color: #F5F8F1 !important;
                        }

                        /* =====================================
                           WATERMARK LOGO
                        ===================================== */

                        .fi-main::before {
                            content: "";
                            position: absolute;
                            width: 500px;
                            height: 550px;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            background-image: url("/images/logoSiaga5.png");
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: cover;
                            opacity: 0.25;
                            z-index: 0;
                            pointer-events: none;
                        }

                        /* =====================================
                           KONTEN DI ATAS WATERMARK
                        ===================================== */

                        .fi-main > * {
                            position: relative;
                            z-index: 1;
                        }

                        /* =====================================
                           KONTEN TRANSPARAN
                        ===================================== */

                        .fi-main-ctn,
                        .fi-page,
                        .fi-page-content {
                            background-color: transparent !important;
                        }

                    </style>
                '
            )

            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )

            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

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
