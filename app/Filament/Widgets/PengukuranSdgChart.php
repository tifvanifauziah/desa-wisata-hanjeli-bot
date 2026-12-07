<?php

namespace App\Filament\Widgets;

use App\Models\IndikatorSdg;
use App\Models\PengukuranSdg;
use Filament\Widgets\Widget;

class PengukuranSdgChart extends Widget
{
    protected string $view = 'filament.widgets.pengukuran-sdg-chart';

    protected int | string | array $columnSpan = 'full';

    public int $tahun;

    public string $modeGrafik = 'semua';

    public function mount(): void
    {
        $this->tahun = (int) now()->year;
    }

    public function ubahTahun($tahun): void
    {
        $tahun = (int) $tahun;

        if ($tahun >= 2000 && $tahun <= 2100) {
            $this->tahun = $tahun;
        }
    }

    public function ubahModeGrafik($mode): void
    {
        $this->modeGrafik = in_array($mode, ['semua', 'tahunan'])
            ? $mode
            : 'semua';
    }

    protected function getViewData(): array
    {
        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $tahunDatabase = PengukuranSdg::query()
            ->where('jenis_periode', 'bulanan')
            ->distinct()
            ->orderBy('tahun')
            ->pluck('tahun')
            ->map(fn ($tahun) => (int) $tahun)
            ->all();

        // Mode grafik menentukan rentang data.
        if ($this->modeGrafik === 'semua') {
            $tahunMulaiGrafik = ! empty($tahunDatabase)
                ? min($tahunDatabase)
                : $this->tahun;

            $tahunAkhirGrafik = ! empty($tahunDatabase)
                ? max($tahunDatabase)
                : $this->tahun;
        } else {
            $tahunMulaiGrafik = $this->tahun;
            $tahunAkhirGrafik = $this->tahun;
        }

        // Mengambil data pengukuran sesuai periode yang dipilih.
        $semuaPengukuran = PengukuranSdg::query()
            ->where('jenis_periode', 'bulanan')
            ->whereBetween('tahun', [
                $tahunMulaiGrafik,
                $tahunAkhirGrafik,
            ])
            ->get()
            ->groupBy('id_indikator')
            ->map(function ($items) {
                return $items->keyBy(
                    fn ($item) => $item->tahun . '-' . $item->bulan
                );
            });

        // Mengambil indikator secara dinamis dari tabel master.
        $indikators = IndikatorSdg::with('satuanSdg')
            ->orderBy('id_indikator')
            ->get();

        $grafik = [];

        foreach ($indikators as $indikator) {
            $pengukuran = $semuaPengukuran->get(
                $indikator->id_indikator,
                collect()
            );

            $points = [];

            for (
                $tahunItem = $tahunMulaiGrafik;
                $tahunItem <= $tahunAkhirGrafik;
                $tahunItem++
            ) {
                foreach ($namaBulan as $nomorBulan => $nama) {
                    $item = $pengukuran->get(
                        $tahunItem . '-' . $nomorBulan
                    );

                    $points[] = [
                        'bulan' => $nama,
                        'tahun' => $tahunItem,
                        'label' => $nama . ' ' . $tahunItem,
                        'nilai' => $item
                            ? (float) $item->nilai
                            : null,
                        'tampil_label' => $this->modeGrafik === 'semua'
                            ? $nomorBulan === 1
                            : true,
                    ];
                }
            }

            $grafik[] = [
                'nama' => $indikator->nama_indikator,
                'satuan' => $indikator->satuanSdg?->nama_satuan ?? '',
                'points' => $points,
                'jumlah_data' => collect($points)
                    ->whereNotNull('nilai')
                    ->count(),
            ];
        }

        return [
            'grafik' => $grafik,
            'tahun' => $this->tahun,
            'modeGrafik' => $this->modeGrafik,
            'tahunMulaiGrafik' => $tahunMulaiGrafik,
            'tahunAkhirGrafik' => $tahunAkhirGrafik,
        ];
    }
}