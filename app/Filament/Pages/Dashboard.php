<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\TopPaketWisataChart;
use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\BookingChart;
use App\Filament\Widgets\PendapatanPerBulanChart;
use App\Filament\Widgets\PrediksiMusimanChart;
use App\Filament\Widgets\PrediksiPendapatanMusimanChart;
use App\Models\Pembayaran;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;

class Dashboard extends Page
{
    protected string $view = 'filament.pages.dashboard';

    protected Width|string|null $maxContentWidth = Width::Full;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    public int $tahun;

    public function mount(): void
    {
        $this->tahun = (int) now()->year;
    }

    public function updatedTahun(): void
    {
        $this->dispatch(
            'tahun-dashboard-diubah',
            tahun: $this->tahun
        );
    }

    public function getTahunPilihan(): array
    {
        $tahunSekarang = (int) now()->year;

        return range(
            max(2026, $tahunSekarang - 5),
            $tahunSekarang + 5
        );
    }

    public function getJumlahPembayaranMenungguVerifikasi(): int
    {
        if (!auth()->user()?->isAdmin()) {
            return 0;
        }

        return Pembayaran::query()
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->count();
    }

    public function getHeading(): string
    {
        return '';
    }

    protected function getFooterWidgets(): array
    {
        return [
            // Tiga kartu statistik
            DashboardStats::class,

            // Dua grafik AI dalam satu baris
            PrediksiMusimanChart::class,
            PrediksiPendapatanMusimanChart::class,

            // Grafik dashboard lainnya
            BookingChart::class,
            TopPaketWisataChart::class,
            PendapatanPerBulanChart::class,
        ];
    }

    protected function getFooterWidgetsData(): array
    {
        return [
            'tahun' => $this->tahun,
        ];
    }

    public function getFooterWidgetsColumns(): int|array
    {
        return 2;
    }
}
