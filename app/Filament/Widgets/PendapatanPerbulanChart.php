<?php

namespace App\Filament\Widgets;

use App\Models\Pembayaran;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class PendapatanPerBulanChart extends ChartWidget
{
    public ?int $tahun = null;

    protected ?string $heading = 'Pendapatan Per Bulan';

    protected int|string|array $columnSpan = 'full';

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

        $pembayarans = Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereHas('pemesanan', function ($query) use ($tahun) {
                $query->where('status_pemesanan', 'Selesai')
                    ->whereHas('jadwalKunjungan', function ($query) use ($tahun) {
                        $query->whereYear('tanggal', $tahun);
                    });
            })
            ->with('pemesanan.jadwalKunjungan')
            ->get();

        $data = array_fill(1, 12, 0);

        foreach ($pembayarans as $pembayaran) {
            $tanggal = $pembayaran->pemesanan?->jadwalKunjungan?->tanggal;

            if ($tanggal) {
                $bulan = (int) $tanggal->format('n');

                $data[$bulan] += (float) $pembayaran->nominal;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => array_values($data),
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
                ],
            ],
        ];
    }
}
