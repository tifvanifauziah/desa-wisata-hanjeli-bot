<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\On;

class DashboardStats extends StatsOverviewWidget
{
    public ?int $tahun = null;

    #[On('tahun-dashboard-diubah')]
    public function perbaruiTahun(int $tahun): void
    {
        $this->tahun = $tahun;
    }

    protected function getStats(): array
    {
        $tahun = $this->tahun ?? (int) now()->year;

        // Total wisatawan
        $totalWisatawan = Pemesanan::query()
            ->where('status_pemesanan', 'Selesai')
            ->where('status_kunjungan', 'Terlaksana')
            ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->sum('jumlah_wisatawan');

        // Total pemesanan
        $totalPemesanan = Pemesanan::query()
            ->where('status_pemesanan', 'Selesai')
            ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->count();

        // Total pendapatan berdasarkan tahun jadwal kunjungan
        $totalPendapatan = Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereHas('pemesanan', function ($query) use ($tahun) {
                $query->where('status_pemesanan', 'Selesai')
                    ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                        $query->whereYear('tanggal', $tahun);
                    });
            })
            ->sum('nominal');

        return [
            Stat::make(
                'Total Wisatawan',
                number_format($totalWisatawan, 0, ',', '.')
            )
                ->description("Wisatawan yang telah berkunjung tahun {$tahun}")
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make(
                'Total Pemesanan',
                number_format($totalPemesanan, 0, ',', '.')
            )
                ->description("Pemesanan selesai tahun {$tahun}")
                ->descriptionIcon('heroicon-m-ticket')
                ->color('primary'),

            Stat::make(
                'Total Pendapatan',
                'Rp ' . number_format((float) $totalPendapatan, 0, ',', '.')
            )
                ->description("Pembayaran terverifikasi tahun {$tahun}")
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}
