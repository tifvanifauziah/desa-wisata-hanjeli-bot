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
            ->maxContentWidth('7xl')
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
                                160deg,
                                #6F9F45 0%,
                                #278F91 38%,
                                #16859A 68%,
                                #57418A 100%
                            ) !important;
                        }


                        /* =====================================
                           SIDEBAR LEBIH COMPACT
                        ===================================== */

                        @media (min-width: 1024px) {
                            .fi-layout {
                                --sidebar-width: 280px !important;
                            }

                            .fi-sidebar {
                                width: 280px !important;
                                min-width: 280px !important;
                            }
                        }

                        /* Ukuran judul grup menu dan tampil satu baris */
                        .fi-sidebar-group-label {
                            font-size: 13px !important;
                            line-height: 1.2rem !important;
                            white-space: nowrap !important;
                        }

                        /* Jarak antar grup menu dibuat lebih rapat */
                        .fi-sidebar-group {
                            margin-top: 0 !important;
                            margin-bottom: 0 !important;
                            padding-top: 0 !important;
                            padding-bottom: 0 !important;
                        }

                        .fi-sidebar-group + .fi-sidebar-group {
                            margin-top: 0 !important;
                        }

                        /* Kurangi ruang kosong di sekitar judul grup */
                        .fi-sidebar-group-button {
                            min-height: 34px !important;
                            padding-top: 5px !important;
                            padding-bottom: 5px !important;
                        }

                        /* Rapatkan jarak daftar item dalam setiap grup */
                        .fi-sidebar-group-items {
                            margin-top: 2px !important;
                            gap: 2px !important;
                        }

                        /* Ukuran tulisan menu */
                        .fi-sidebar-item-label {
                            font-size: 13px !important;
                            line-height: 1.25rem !important;
                        }

                        /* Ukuran ikon menu */
                        .fi-sidebar-item-icon {
                            width: 18px !important;
                            height: 18px !important;
                        }

                        /* Tinggi dan padding setiap menu */
                        .fi-sidebar-item-button {
                            min-height: 36px !important;
                            padding: 6px 10px !important;
                        }

                        /* =====================================
                           RAPATKAN SEMUA JARAK SIDEBAR
                        ===================================== */

                        /* Jarak vertikal antar grup menu Filament */
                        .fi-sidebar-nav-groups {
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 8px !important;
                            padding-top: 6px !important;
                            padding-bottom: 6px !important;
                        }

                        .fi-sidebar-nav-groups > li,
                        .fi-sidebar-group {
                            margin-block: 0 !important;
                            padding-block: 0 !important;
                            gap: 0 !important;
                        }

                        /* Jarak antara Dashboard dan grup pertama */
                        .fi-sidebar-nav > *,
                        .fi-sidebar-nav-groups > * {
                            margin-block: 0 !important;
                        }

                        /* Jarak judul grup ke item pertama */
                        .fi-sidebar-group-button {
                            margin: 0 !important;
                            min-height: 32px !important;
                            padding-top: 3px !important;
                            padding-bottom: 3px !important;
                        }

                        .fi-sidebar-group-items {
                            margin-top: 0 !important;
                            padding-top: 0 !important;
                            gap: 1px !important;
                        }

                        /* Jarak antar menu di dalam grup */
                        .fi-sidebar-item {
                            margin: 0 !important;
                            padding: 0 !important;
                        }

                        .fi-sidebar-item-button {
                            min-height: 34px !important;
                            padding-top: 4px !important;
                            padding-bottom: 4px !important;
                        }

                        .fi-sidebar-nav {
                            gap: 0 !important;
                            padding-top: 0 !important;
                        }

                        /* Beri ruang antara header/logo dan menu Dashboard */
                        .fi-sidebar-nav > *:first-child {
                            margin-top: 12px !important;
                        }

                        /* Tambahan ruang atas untuk area navigasi */
                        .fi-sidebar-nav {
                            padding-top: 4px !important;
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

                        /* Lebar halaman mengikuti maxContentWidth panel */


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
                           KONTEN UTAMA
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



                        /* =====================================
                           PEMBAGIAN PENDAPATAN - REPEATER
                        ===================================== */

                        /* Card layanan: hijau muda */
                        .fi-page .fi-fo-repeater-item:has(> .fi-fo-repeater > .fi-fo-repeater-items) {
                            background: #F0F7F2 !important;
                            border: 1px solid #C9DDCE !important;
                            border-radius: 14px !important;
                            padding: 14px !important;
                            box-shadow: 0 2px 5px rgba(45, 100, 65, 0.05) !important;
                        }

                        /* Card penerima: putih dengan border lembut */
                        .fi-page .fi-fo-repeater .fi-fo-repeater-item {
                            background: #FFFFFF !important;
                            border: 1px solid #DCE8DF !important;
                            border-radius: 10px !important;
                            box-shadow: none !important;
                            margin-bottom: 10px !important;
                        }

                        /* Area daftar penerima */
                        .fi-page .fi-fo-repeater .fi-fo-repeater {
                            background: #EAF3ED !important;
                            border: 1px solid #D5E5DA !important;
                            border-radius: 12px !important;
                            padding: 12px !important;
                        }

                        /* Jarak antar item repeater */
                        .fi-page .fi-fo-repeater-items {
                            gap: 16px !important;
                        }

                        /* Label input */
                        .fi-page .fi-fo-repeater-item label {
                            color: #315B45 !important;
                            font-weight: 600 !important;
                        }

                        /* Tombol tambah penerima */
                        .fi-page .fi-fo-repeater .fi-fo-repeater-add {
                            color: #267A55 !important;
                            font-weight: 600 !important;
                        }

                        /* Input */
                        .fi-page .fi-fo-repeater-item input,
                        .fi-page .fi-fo-repeater-item .fi-select-input {
                            border-radius: 8px !important;
                        }



                        /* =====================================
                           TEMA KONTEN GRADASI WARNA LOGO HANJELI
                        ===================================== */

                        /* BACKGROUND BELAKANG HALAMAN: GRADASI HANJELI */
                        html,
                        body,
                        .fi-body,
                        .fi-layout {
                            background: linear-gradient(
                                120deg,
                                #EDF5E5 0%,
                                #E5F1EC 38%,
                                #E1EFF0 68%,
                                #EEE8F5 100%
                            ) fixed !important;
                        }

                        /* Area utama di belakang breadcrumb, judul, dan tabel */
                        .fi-main,
                        .fi-main-ctn {
                            background: linear-gradient(
                                120deg,
                                #EDF5E5 0%,
                                #E5F1EC 38%,
                                #E1EFF0 68%,
                                #EEE8F5 100%
                            ) !important;
                        }

                        /* Isi halaman transparan agar gradasi belakang terlihat */
                        .fi-page,
                        .fi-page-content {
                            background: transparent !important;
                        }

                        /* Permukaan tabel dan kartu */
                        .fi-ta-ctn,
                        .fi-section,
                        .fi-wi-stats-overview-stat,
                        .fi-wi-chart > div {
                            border: 1px solid #DCE5E4 !important;
                            box-shadow: 0 3px 12px rgba(42, 91, 105, 0.07) !important;
                        }

                        /* Header tabel memakai gradasi hijau, teal, biru, dan ungu logo */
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
                            background: #278A7F !important;
                            background-image: none !important;
                            border-color: #20776F !important;
                        }

                        /* Baris tabel putih dengan selang-seling warna lembut */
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
                            background: rgba(255, 255, 255, 0.94) !important;
                            transition: background 0.2s ease, box-shadow 0.2s ease !important;
                        }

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
                            background: linear-gradient(90deg, #F1F7EB 0%, #EFF7F7 58%, #F4F0F8 100%) !important;
                        }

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
                            background: linear-gradient(90deg, #E5F0D9 0%, #DDF0EF 58%, #E9E1F2 100%) !important;
                        }

                        /* Tombol New: samakan hijau dengan tombol Download PDF */
                        .fi-header-actions .fi-btn,
                        .fi-page-header-actions .fi-btn,
                        .fi-page-header-actions button,
                        .fi-btn-color-primary,
                        .fi-btn.fi-color-primary,
                        button.fi-btn-color-primary {
                            background-color: #00D879 !important;
                            background-image: none !important;
                            border-color: #00D879 !important;
                            color: #075B3A !important;
                            box-shadow: none !important;
                        }

                        .fi-header-actions .fi-btn:hover,
                        .fi-page-header-actions .fi-btn:hover,
                        .fi-page-header-actions button:hover,
                        .fi-btn-color-primary:hover,
                        .fi-btn.fi-color-primary:hover {
                            background-color: #00C96F !important;
                            background-image: none !important;
                            border-color: #00C96F !important;
                            color: #064B31 !important;
                            filter: none !important;
                        }

                        /* Border dan garis pemisah bernuansa teal */
                        .fi-ta-cell {
                            border-color: #DCE7E4 !important;
                        }

                        /* Card repeater tetap terang agar form mudah dibaca */
                        .fi-page .fi-fo-repeater-item {
                            border-color: #D7E4E2 !important;
                        }

                        /* Hilangkan watermark/logo besar di belakang konten halaman */
                        .fi-main::before,
                        .fi-main::after {
                            content: none !important;
                            display: none !important;
                            background-image: none !important;
                        }

                        .fi-main {
                            background-image: linear-gradient(
                                120deg,
                                #EDF5E5 0%,
                                #E5F1EC 38%,
                                #E1EFF0 68%,
                                #EEE8F5 100%
                            ) !important;
                        }

                        /* =====================================
                           MODAL CREATE / EDIT / VIEW LEBIH COMPACT
                        ===================================== */

                        /* Lebarkan modal Create / Edit / View ke samping */
                        .fi-modal .fi-modal-window,
                        .fi-modal-window {
                            box-sizing: border-box !important;
                            width: 850px !important;
                            min-width: min(850px, calc(100vw - 2rem)) !important;
                            max-width: calc(100vw - 2rem) !important;
                            flex: 0 1 850px !important;
                        }

                        /* Paksa elemen dialog di dalam modal mengikuti wrapper */
                        .fi-modal .fi-modal-window > div,
                        .fi-modal-window > div {
                            max-width: 100% !important;
                        }

                        /* Pastikan isi modal mengikuti lebar panel */
                        .fi-modal-window .fi-modal-content,
                        .fi-modal .fi-modal-window .fi-modal-content {
                            width: 100% !important;
                            max-width: 100% !important;
                        }

                        /* Isi modal mengikuti lebar jendela */
                        .fi-modal-window .fi-modal-content {
                            width: 100% !important;
                            max-width: 100% !important;
                        }

                        /* Kurangi padding bagian konten modal */
                        .fi-modal-window .fi-modal-content > * {
                            padding: 12px !important;
                        }

                        /* Rapatkan jarak antar komponen form */
                        .fi-modal-window .fi-fo-component-ctn {
                            row-gap: 10px !important;
                            column-gap: 12px !important;
                        }

                        /* Kurangi padding section form */
                        .fi-modal-window .fi-section-content {
                            padding: 12px !important;
                        }

                        /* Ukuran modal tetap responsif di layar kecil */
                        @media (max-width: 640px) {
                            .fi-modal-window,
                            .fi-modal .fi-modal-window {
                                width: calc(100vw - 1rem) !important;
                                min-width: 0 !important;
                                max-width: calc(100vw - 1rem) !important;
                                flex: 0 1 calc(100vw - 1rem) !important;
                            }
                        }

                        /* =====================================
                           PERBAIKAN RESPONSIVE TABEL
                           Desktop tetap normal, layar kecil dapat scroll
                           horizontal dan teks tidak terpotong per karakter.
                        ===================================== */

                        .pemesanan-table .fi-ta-content,
                        .users-table .fi-ta-content,
                        .pihak-penerima-table .fi-ta-content,
                        .paket-wisata-table .fi-ta-content,
                        .layanan-table .fi-ta-content,
                        .indikator-sdgs-table .fi-ta-content,
                        .rekening-table .fi-ta-content,
                        .jadwal-kunjungan-table .fi-ta-content,
                        .wisatawan-table .fi-ta-content,
                        .pengukuran-sdgs-table .fi-ta-content,
                        .pembayaran-table .fi-ta-content,
                        .pembagian-pendapatan-table .fi-ta-content {
                            display: block !important;
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                            -webkit-overflow-scrolling: touch !important;
                        }

                        .pemesanan-table table.fi-ta-table,
                        .users-table table.fi-ta-table,
                        .pihak-penerima-table table.fi-ta-table,
                        .paket-wisata-table table.fi-ta-table,
                        .layanan-table table.fi-ta-table,
                        .indikator-sdgs-table table.fi-ta-table,
                        .rekening-table table.fi-ta-table,
                        .jadwal-kunjungan-table table.fi-ta-table,
                        .wisatawan-table table.fi-ta-table,
                        .pengukuran-sdgs-table table.fi-ta-table,
                        .pembayaran-table table.fi-ta-table,
                        .pembagian-pendapatan-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 100% !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .pemesanan-table .fi-ta-table th,
                        .pemesanan-table .fi-ta-table td,
                        .users-table .fi-ta-table th,
                        .users-table .fi-ta-table td,
                        .pihak-penerima-table .fi-ta-table th,
                        .pihak-penerima-table .fi-ta-table td,
                        .paket-wisata-table .fi-ta-table th,
                        .paket-wisata-table .fi-ta-table td,
                        .layanan-table .fi-ta-table th,
                        .layanan-table .fi-ta-table td,
                        .indikator-sdgs-table .fi-ta-table th,
                        .indikator-sdgs-table .fi-ta-table td,
                        .rekening-table .fi-ta-table th,
                        .rekening-table .fi-ta-table td,
                        .jadwal-kunjungan-table .fi-ta-table th,
                        .jadwal-kunjungan-table .fi-ta-table td,
                        .wisatawan-table .fi-ta-table th,
                        .wisatawan-table .fi-ta-table td,
                        .pengukuran-sdgs-table .fi-ta-table th,
                        .pengukuran-sdgs-table .fi-ta-table td,
                        .pembayaran-table .fi-ta-table th,
                        .pembayaran-table .fi-ta-table td,
                        .pembagian-pendapatan-table .fi-ta-table th,
                        .pembagian-pendapatan-table .fi-ta-table td {
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                            min-width: max-content !important;
                            vertical-align: middle !important;
                        }

                        /* Kolom nomor tetap ringkas */
                        .pemesanan-table .fi-ta-table th:first-child,
                        .pemesanan-table .fi-ta-table td:first-child,
                        .users-table .fi-ta-table th:first-child,
                        .users-table .fi-ta-table td:first-child,
                        .pihak-penerima-table .fi-ta-table th:first-child,
                        .pihak-penerima-table .fi-ta-table td:first-child,
                        .paket-wisata-table .fi-ta-table th:first-child,
                        .paket-wisata-table .fi-ta-table td:first-child,
                        .layanan-table .fi-ta-table th:first-child,
                        .layanan-table .fi-ta-table td:first-child,
                        .indikator-sdgs-table .fi-ta-table th:first-child,
                        .indikator-sdgs-table .fi-ta-table td:first-child,
                        .rekening-table .fi-ta-table th:first-child,
                        .rekening-table .fi-ta-table td:first-child {
                            width: 64px !important;
                            min-width: 64px !important;
                        }

                        /* Harga, tanggal, badge, dan tombol aksi tidak pecah */
                        .fi-ta-table .fi-ta-actions,
                        .fi-ta-table .fi-ta-actions *,
                        .fi-ta-table .fi-badge,
                        .fi-ta-table time {
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                        }

                        .fi-ta-table .fi-ta-cell > div,
                        .fi-ta-table .fi-ta-cell > span {
                            min-width: max-content !important;
                            max-width: none !important;
                        }

                        /* =====================================
                           KHUSUS TABEL INDIKATOR SDGS
                           Urutan kolom Filament:
                           1 checkbox, 2 No., 3 Nama, 4 Deskripsi,
                           5 Pilar, 6 Tujuan, 7 Satuan, 8 Aksi.
                        ===================================== */

                        .indikator-sdgs-table .fi-ta-content {
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                        }

                        .indikator-sdgs-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 100% !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .indikator-sdgs-table .fi-ta-table th,
                        .indikator-sdgs-table .fi-ta-table td {
                            white-space: normal !important;
                            word-break: normal !important;
                            overflow-wrap: break-word !important;
                            vertical-align: middle !important;
                        }

                        /* Checkbox */
                        .indikator-sdgs-table .fi-ta-table th:first-child,
                        .indikator-sdgs-table .fi-ta-table td:first-child {
                            width: 48px !important;
                            min-width: 48px !important;
                            max-width: 48px !important;
                        }

                        /* No. - dibuat ramping */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(2),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(2) {
                            width: 55px !important;
                            min-width: 55px !important;
                            max-width: 55px !important;
                            padding-left: 6px !important;
                            padding-right: 6px !important;
                            text-align: center !important;
                            white-space: nowrap !important;
                        }

                        /* Nama Indikator */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(3),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(3) {
                            width: 210px !important;
                            min-width: 210px !important;
                        }

                        /* Deskripsi */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(4),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(4) {
                            width: 260px !important;
                            min-width: 260px !important;
                        }

                        /* Pilar SDGs */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(5),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(5) {
                            width: 180px !important;
                            min-width: 180px !important;
                        }

                        /* Tujuan SDGs */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(6),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(6) {
                            width: 200px !important;
                            min-width: 200px !important;
                        }

                        /* Satuan */
                        .indikator-sdgs-table .fi-ta-table th:nth-child(7),
                        .indikator-sdgs-table .fi-ta-table td:nth-child(7) {
                            width: 130px !important;
                            min-width: 130px !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                        }

                        /* Aksi tidak boleh terpecah */
                        .indikator-sdgs-table .fi-ta-actions,
                        .indikator-sdgs-table .fi-ta-actions * {
                            white-space: nowrap !important;
                            word-break: normal !important;
                            overflow-wrap: normal !important;
                        }


                        /* =====================================
                           JARAK KOLOM TABEL LAYANAN
                        ===================================== */

                        .layanan-table .fi-ta-header-cell,
                        .layanan-table .fi-ta-cell {
                            padding-left: 18px !important;
                            padding-right: 18px !important;
                        }

                        /* Jarak antar tombol View, Edit, dan Delete */
                        .layanan-table .fi-ta-actions {
                            display: flex !important;
                            align-items: center !important;
                            gap: 10px !important;
                            white-space: nowrap !important;
                        }

                        /* =====================================
                           LAYOUT KHUSUS TABEL LAYANAN
                           Jaga lebar kolom agar teks tidak pecah
                           per huruf ketika jarak kolom ditambah.
                        ===================================== */

                        .layanan-table .fi-ta-content {
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                        }

                        .layanan-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 100% !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .layanan-table .fi-ta-table th {
                            white-space: nowrap !important;
                            word-break: normal !important;
                            overflow-wrap: normal !important;
                            padding-left: 14px !important;
                            padding-right: 14px !important;
                        }

                        .layanan-table .fi-ta-table td {
                            padding-left: 14px !important;
                            padding-right: 14px !important;
                            vertical-align: middle !important;
                            word-break: normal !important;
                            overflow-wrap: normal !important;
                        }

                        /* Checkbox */
                        .layanan-table .fi-ta-table th:first-child,
                        .layanan-table .fi-ta-table td:first-child {
                            width: 48px !important;
                            min-width: 48px !important;
                            max-width: 48px !important;
                        }

                        /* Nomor */
                        .layanan-table .fi-ta-table th:nth-child(2),
                        .layanan-table .fi-ta-table td:nth-child(2) {
                            width: 55px !important;
                            min-width: 55px !important;
                            max-width: 55px !important;
                            text-align: center !important;
                            white-space: nowrap !important;
                        }

                        /* Nama layanan */
                        .layanan-table .fi-ta-table th:nth-child(3),
                        .layanan-table .fi-ta-table td:nth-child(3) {
                            min-width: 190px !important;
                            width: 190px !important;
                        }

                        .layanan-table .fi-ta-table td:nth-child(3) {
                            white-space: normal !important;
                            overflow-wrap: break-word !important;
                        }

                        /* Harga */
                        .layanan-table .fi-ta-table th:nth-child(4),
                        .layanan-table .fi-ta-table td:nth-child(4) {
                            min-width: 115px !important;
                            width: 115px !important;
                            white-space: nowrap !important;
                        }

                        /* Satuan harga */
                        .layanan-table .fi-ta-table th:nth-child(5),
                        .layanan-table .fi-ta-table td:nth-child(5) {
                            min-width: 140px !important;
                            width: 140px !important;
                            white-space: nowrap !important;
                        }

                        /* Kategori layanan */
                        .layanan-table .fi-ta-table th:nth-child(6),
                        .layanan-table .fi-ta-table td:nth-child(6) {
                            min-width: 200px !important;
                            width: 200px !important;
                            white-space: nowrap !important;
                        }

                        /* Aksi */
                        .layanan-table .fi-ta-table th:last-child,
                        .layanan-table .fi-ta-table td:last-child {
                            min-width: 190px !important;
                            width: 190px !important;
                            white-space: nowrap !important;
                        }

                        /* =====================================
                           WARNA TABEL MITRA - SAMA DENGAN JADWAL KUNJUNGAN
                        ===================================== */
                        .mitra-table thead,
                        .mitra-table thead tr,
                        .mitra-table thead th,
                        .mitra-table .fi-ta-header-cell {
                            background: #278A7F !important;
                            background-image: none !important;
                            border-color: #20776F !important;
                        }

                        .mitra-table thead th,
                        .mitra-table thead th *,
                        .mitra-table .fi-ta-header-cell,
                        .mitra-table .fi-ta-header-cell * {
                            color: #FFFFFF !important;
                            font-weight: 600 !important;
                        }

                        .mitra-table .fi-ta-row {
                            background: rgba(255, 255, 255, 0.94) !important;
                            transition: background 0.2s ease, box-shadow 0.2s ease !important;
                        }

                        .mitra-table .fi-ta-row:nth-child(even) {
                            background: linear-gradient(90deg, #F1F7EB 0%, #EFF7F7 58%, #F4F0F8 100%) !important;
                        }

                        .mitra-table .fi-ta-row:hover {
                            background: linear-gradient(90deg, #E5F0D9 0%, #DDF0EF 58%, #E9E1F2 100%) !important;
                        }

                        .mitra-table .fi-ta-cell {
                            border-color: #DCE7E4 !important;
                            background-color: transparent !important;
                        }

                        /* =====================================
                           PERBAIKAN KHUSUS TABEL PEMESANAN
                           Pertahankan lebar kolom agar judul dan isi
                           tidak terpotong menjadi satu huruf per baris.
                        ===================================== */
                        .pemesanan-table .fi-ta-content {
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                        }

                        .pemesanan-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 1200px !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .pemesanan-table .fi-ta-table th,
                        .pemesanan-table .fi-ta-table td {
                            min-width: max-content !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                        }

                        .pemesanan-table .fi-ta-table th > *,
                        .pemesanan-table .fi-ta-table td > *,
                        .pemesanan-table .fi-ta-table .fi-ta-text {
                            max-width: none !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                        }


                        /* =====================================
                           LAYOUT KHUSUS TABEL PAKET WISATA
                           Lebarkan kolom agar header tidak terpotong
                           dan teks tabel lebih nyaman dibaca.
                        ===================================== */

                        .paket-wisata-table .fi-ta-content {
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                        }

                        .paket-wisata-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 1100px !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .paket-wisata-table .fi-ta-table th,
                        .paket-wisata-table .fi-ta-table td {
                            vertical-align: middle !important;
                            white-space: normal !important;
                            overflow-wrap: break-word !important;
                            word-break: normal !important;
                        }

                        .paket-wisata-table .fi-ta-table th:first-child,
                        .paket-wisata-table .fi-ta-table td:first-child {
                            width: 48px !important;
                            min-width: 48px !important;
                            max-width: 48px !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(2),
                        .paket-wisata-table .fi-ta-table td:nth-child(2) {
                            width: 55px !important;
                            min-width: 55px !important;
                            max-width: 55px !important;
                            text-align: center !important;
                            white-space: nowrap !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(3),
                        .paket-wisata-table .fi-ta-table td:nth-child(3) {
                            width: 160px !important;
                            min-width: 160px !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(4),
                        .paket-wisata-table .fi-ta-table td:nth-child(4) {
                            width: 210px !important;
                            min-width: 210px !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(5),
                        .paket-wisata-table .fi-ta-table td:nth-child(5) {
                            width: 150px !important;
                            min-width: 150px !important;
                            white-space: nowrap !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(6),
                        .paket-wisata-table .fi-ta-table td:nth-child(6) {
                            width: 100px !important;
                            min-width: 100px !important;
                            white-space: nowrap !important;
                        }

                        .paket-wisata-table .fi-ta-table th:nth-child(7),
                        .paket-wisata-table .fi-ta-table td:nth-child(7) {
                            width: 190px !important;
                            min-width: 190px !important;
                        }

                        .paket-wisata-table .fi-ta-table th:last-child,
                        .paket-wisata-table .fi-ta-table td:last-child {
                            width: 190px !important;
                            min-width: 190px !important;
                            white-space: nowrap !important;
                        }

                        .paket-wisata-table .fi-ta-actions,
                        .paket-wisata-table .fi-ta-actions * {
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                        }


                        /* =====================================
                           FINAL OVERRIDE - PEMBAGIAN PENDAPATAN
                           Override aturan global tabel yang sebelumnya
                           mematikan scroll horizontal.
                        ===================================== */

                        .pembagian-pendapatan-table {
                            width: 100% !important;
                            max-width: 100% !important;
                            min-width: 0 !important;
                        }

                        .pembagian-pendapatan-table .fi-ta-ctn {
                            width: 100% !important;
                            max-width: 100% !important;
                            min-width: 0 !important;
                        }

                        .pembagian-pendapatan-table .fi-ta-content {
                            display: block !important;
                            width: 100% !important;
                            max-width: 100% !important;
                            min-width: 0 !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                            -webkit-overflow-scrolling: touch !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table {
                            display: table !important;
                            width: max-content !important;
                            min-width: 1250px !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th,
                        .pembagian-pendapatan-table table.fi-ta-table td {
                            min-width: 0 !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                            vertical-align: middle !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(1),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(1) {
                            width: 48px !important;
                            min-width: 48px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(2),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(2) {
                            width: 55px !important;
                            min-width: 55px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(3),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(3) {
                            width: 135px !important;
                            min-width: 135px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(4),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(4) {
                            width: 145px !important;
                            min-width: 145px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(5),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(5) {
                            width: 175px !important;
                            min-width: 175px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(6),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(6) {
                            width: 165px !important;
                            min-width: 165px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(7),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(7) {
                            width: 165px !important;
                            min-width: 165px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:nth-child(8),
                        .pembagian-pendapatan-table table.fi-ta-table td:nth-child(8) {
                            width: 175px !important;
                            min-width: 175px !important;
                        }

                        .pembagian-pendapatan-table table.fi-ta-table th:last-child,
                        .pembagian-pendapatan-table table.fi-ta-table td:last-child {
                            width: 210px !important;
                            min-width: 210px !important;
                        }

                        .pembagian-pendapatan-table .fi-ta-actions,
                        .pembagian-pendapatan-table .fi-ta-actions * {
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                            word-break: normal !important;
                        }



                        /* =====================================
                           KHUSUS TABEL PENGUKURAN SDGs
                           Scroll horizontal + lebar kolom stabil.
                           Aturan ini diletakkan paling akhir agar
                           mengalahkan CSS layout tabel global.
                        ===================================== */

                        .pengukuran-sdgs-table,
                        .pengukuran-sdgs-table .fi-ta-ctn {
                            width: 100% !important;
                            max-width: 100% !important;
                            min-width: 0 !important;
                        }

                        .pengukuran-sdgs-table .fi-ta-content {
                            display: block !important;
                            width: 100% !important;
                            max-width: 100% !important;
                            overflow-x: auto !important;
                            overflow-y: hidden !important;
                            -webkit-overflow-scrolling: touch !important;
                        }

                        .pengukuran-sdgs-table table.fi-ta-table {
                            width: max-content !important;
                            min-width: 1150px !important;
                            max-width: none !important;
                            table-layout: auto !important;
                        }

                        .pengukuran-sdgs-table table.fi-ta-table th,
                        .pengukuran-sdgs-table table.fi-ta-table td {
                            vertical-align: middle !important;
                            white-space: normal !important;
                            word-break: normal !important;
                            overflow-wrap: break-word !important;
                        }

                        /* Checkbox */
                        .pengukuran-sdgs-table table.fi-ta-table th:first-child,
                        .pengukuran-sdgs-table table.fi-ta-table td:first-child {
                            width: 48px !important;
                            min-width: 48px !important;
                            max-width: 48px !important;
                        }

                        /* No. */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(2),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(2) {
                            width: 55px !important;
                            min-width: 55px !important;
                            max-width: 55px !important;
                            text-align: center !important;
                            white-space: nowrap !important;
                        }

                        /* Indikator SDGs */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(3),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(3) {
                            width: 210px !important;
                            min-width: 210px !important;
                        }

                        /* Jenis Periode */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(4),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(4) {
                            width: 135px !important;
                            min-width: 135px !important;
                        }

                        /* Bulan: jangan pecah kata Desember per huruf */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(5),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(5) {
                            width: 125px !important;
                            min-width: 125px !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                        }

                        /* Tahun */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(6),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(6) {
                            width: 100px !important;
                            min-width: 100px !important;
                            white-space: nowrap !important;
                        }

                        /* Nilai */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(7),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(7) {
                            width: 160px !important;
                            min-width: 160px !important;
                            white-space: nowrap !important;
                            overflow-wrap: normal !important;
                        }

                        /* Keterangan */
                        .pengukuran-sdgs-table table.fi-ta-table th:nth-child(8),
                        .pengukuran-sdgs-table table.fi-ta-table td:nth-child(8) {
                            width: 250px !important;
                            min-width: 250px !important;
                        }

                        /* Aksi */
                        .pengukuran-sdgs-table table.fi-ta-table th:last-child,
                        .pengukuran-sdgs-table table.fi-ta-table td:last-child {
                            width: 190px !important;
                            min-width: 190px !important;
                            white-space: nowrap !important;
                        }

                        .pengukuran-sdgs-table .fi-ta-actions,
                        .pengukuran-sdgs-table .fi-ta-actions * {
                            white-space: nowrap !important;
                            word-break: normal !important;
                            overflow-wrap: normal !important;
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
