<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class BookingChart extends ChartWidget
{
    public ?int $tahun = null;

    protected ?string $heading = 'Jumlah Kunjungan Wisatawan per Bulan';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    #[On('tahun-dashboard-diubah')]
    public function perbaruiTahun(int $tahun): void
    {
        $this->tahun = $tahun;
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $tahun = $this->tahun ?? (int) now()->year;

        $pemesanan = Pemesanan::query()
            ->where('status_pemesanan', 'Selesai')
            ->where('status_kunjungan', 'Terlaksana')
            ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->with('jadwalKunjungan')
            ->get();

        $dataBulanan = array_fill(1, 12, 0);

        foreach ($pemesanan as $item) {
            if ($item->jadwalKunjungan && $item->jadwalKunjungan->tanggal) {
                $bulan = (int) $item->jadwalKunjungan->tanggal->format('n');

                $dataBulanan[$bulan] += (int) $item->jumlah_wisatawan;
            }
        }

        $data = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $data[] = $dataBulanan[$bulan];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Wisatawan',
                    'data' => $data,
                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],

            'labels' => [
                'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember',
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,

            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],

            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
