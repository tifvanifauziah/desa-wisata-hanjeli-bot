<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use App\Models\HasilPrediksiMusiman;
use App\Services\PrediksiMusimanService;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class PrediksiMusimanChart extends Widget
{
    protected string $view = 'filament.widgets.prediksi-musiman-chart';

    protected int|string|array $columnSpan = 1;

    public ?int $tahun = null;

    public bool $sedangMemproses = false;

    public ?string $pesanError = null;

    private array $musim = [
        'Liburan Sekolah' => [6, 7],
        'Libur Lebaran' => [3, 4],
        'Libur Natal' => [12],
        'Tahun Baru' => [1],
    ];

    #[On('tahun-dashboard-diubah')]
    public function perbaruiTahun(int $tahun): void
    {
        $this->tahun = $tahun;
        $this->pesanError = null;
    }

    private function getTahunAktual(): int
    {
        return $this->tahun ?? (int) now()->year;
    }

    private function getTahunPrediksi(): int
    {
        return $this->getTahunAktual() + 1;
    }

    public function generatePrediksi(): void
    {
        $this->sedangMemproses = true;
        $this->pesanError = null;

        try {
            $tahunAktual = $this->getTahunAktual();
            $tahunTarget = $this->getTahunPrediksi();

            $bulanMusim = array_merge(
                ...array_values($this->musim)
            );

            $totalHistoris = $this->hitungWisatawan(
                $tahunAktual,
                $bulanMusim
            );

            if ($totalHistoris <= 0) {
                throw new \RuntimeException(
                    "Belum tersedia data kunjungan tahun {$tahunAktual} untuk dianalisis."
                );
            }

            app(PrediksiMusimanService::class)
                ->generate($tahunTarget);

            Notification::make()
                ->title('Prediksi AI berhasil dibuat')
                ->body(
                    "Data aktual {$tahunAktual} berhasil dianalisis Gemini untuk prediksi {$tahunTarget}."
                )
                ->success()
                ->send();

        } catch (\Throwable $e) {
            report($e);

            $this->pesanError = $e->getMessage();

            Notification::make()
                ->title('Prediksi AI gagal')
                ->body($this->pesanError)
                ->danger()
                ->send();

        } finally {
            $this->sedangMemproses = false;
        }
    }

    protected function getViewData(): array
    {
        $tahunAktual = $this->getTahunAktual();
        $tahunTarget = $this->getTahunPrediksi();

        $hasilTersimpan = HasilPrediksiMusiman::query()
            ->where('tahun', $tahunTarget)
            ->first();

        $prediksiTersimpan = collect(
            $hasilTersimpan?->hasil_prediksi ?? []
        );

        $dataMusim = [];
        $totalAktual = 0;
        $totalPrediksi = 0;

        foreach ($this->musim as $nama => $bulan) {

            $aktual = $this->hitungWisatawan(
                $tahunAktual,
                $bulan
            );

            $itemPrediksi = $prediksiTersimpan->firstWhere(
                'musim',
                $nama
            );

            $prediksi = is_array($itemPrediksi)
                && isset($itemPrediksi['nilai_prediksi'])
                ? (int) $itemPrediksi['nilai_prediksi']
                : null;

            $dataMusim[] = [
                'nama' => $nama,
                'aktual' => $aktual,
                'prediksi' => $prediksi,
                'keterangan' => $itemPrediksi['keterangan'] ?? null,
            ];

            $totalAktual += $aktual;

            if ($prediksi !== null) {
                $totalPrediksi += $prediksi;
            }
        }

        $maksimum = 1;

        foreach ($dataMusim as $item) {
            $maksimum = max(
                $maksimum,
                $item['aktual'],
                $item['prediksi'] ?? 0
            );
        }

        $musimTeramai = collect($dataMusim)
            ->sortByDesc('aktual')
            ->first();

        $jumlahPeriodeDenganData = collect($dataMusim)
            ->whereNotNull('prediksi')
            ->count();

        return [
            'tahunAktual' => $tahunAktual,
            'tahunTarget' => $tahunTarget,
            'dataMusim' => $dataMusim,
            'totalAktual' => $totalAktual,
            'totalPrediksi' => $totalPrediksi,
            'maksimum' => $maksimum,
            'musimTeramai' => $musimTeramai,
            'jumlahPeriodeDenganData' => $jumlahPeriodeDenganData,
            'hasilTersimpan' => $hasilTersimpan,
            'prediksiTersedia' => $hasilTersimpan !== null,
            'analisisAI' => $hasilTersimpan?->analisis,
        ];
    }

    private function hitungWisatawan(
        int $tahun,
        array $bulan
    ): int {
        return (int) Pemesanan::query()
            ->where(function ($query) {
                $query->whereNull('status_pemesanan')
                    ->orWhere(
                        'status_pemesanan',
                        '!=',
                        'Dibatalkan'
                    );
            })
            ->whereHas('jadwalKunjungan', function ($query) use (
                $tahun,
                $bulan
            ) {
                $query
                    ->whereYear('tanggal', $tahun)
                    ->whereIn(
                        DB::raw('MONTH(tanggal)'),
                        $bulan
                    );
            })
            ->sum('jumlah_wisatawan');
    }
}
