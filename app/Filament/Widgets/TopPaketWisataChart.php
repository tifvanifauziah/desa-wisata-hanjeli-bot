<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class TopPaketWisataChart extends ChartWidget
{
    public ?int $tahun = null;

    protected ?string $heading = 'Top 3 Paket Wisata Terpopuler';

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

        $paketTerpopuler = Pemesanan::query()
            ->join(
                'paket_wisata',
                'pemesanans.id_paket',
                '=',
                'paket_wisata.id_paket'
            )
            ->where('pemesanans.status_pemesanan', 'Selesai')
            ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                $query->whereYear('tanggal', $tahun);
            })
            ->select(
                'paket_wisata.id_paket',
                'paket_wisata.nama_paket'
            )
            ->selectRaw('COUNT(pemesanans.id_pemesanan) as total_pemesanan')
            ->groupBy(
                'paket_wisata.id_paket',
                'paket_wisata.nama_paket'
            )
            ->orderByDesc('total_pemesanan')
            ->limit(3)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pemesanan',

                    'data' => $paketTerpopuler
                        ->pluck('total_pemesanan')
                        ->map(fn ($total) => (int) $total)
                        ->toArray(),

                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],

            'labels' => $paketTerpopuler
                ->pluck('nama_paket')
                ->toArray(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'maintainAspectRatio' => false,

            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],

            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
