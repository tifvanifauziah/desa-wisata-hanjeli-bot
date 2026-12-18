<?php

namespace App\Filament\Widgets;

use App\Models\Pembayaran;
use App\Models\HasilPrediksiPendapatan;
use App\Services\PrediksiPendapatanService;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;

class PrediksiPendapatanMusimanChart extends Widget
{
    protected string $view = 'filament.widgets.prediksi-pendapatan-musiman-chart';

    protected int|string|array $columnSpan = 1;

    public ?int $tahun = null;

    public ?int $tahunAktual = null;

    public array $dataPrediksi = [];

    public array $dataAktual = [];

    public ?string $analisis = null;

    public ?string $sumber = null;

    public ?string $error = null;

    public bool $sedangMemproses = false;

    private array $musim = [
        'Liburan Sekolah' => [6, 7],
        'Libur Lebaran' => [3, 4],
        'Libur Natal' => [12],
        'Tahun Baru' => [1],
    ];

    /**
     * Mengikuti tahun yang dipilih pada Ringkasan Dashboard.
     */
    public function mount(): void
    {
        $this->tahunAktual = (int) now()->year;
        $this->tahun = $this->tahunAktual + 1;

        $this->muatHasilPrediksi();
        $this->ambilDataAktual();
    }

    /**
     * Menerima perubahan tahun dari Ringkasan Dashboard.
     */
    #[On('tahun-dashboard-diubah')]
    public function perbaruiTahun(int $tahun): void
    {
        $this->tahunAktual = $tahun;
        $this->tahun = $tahun + 1;

        $this->error = null;

        $this->muatHasilPrediksi();
        $this->ambilDataAktual();
    }

    /**
     * Mengambil hasil prediksi yang sudah tersimpan.
     */
    private function muatHasilPrediksi(): void
    {
        $hasil = HasilPrediksiPendapatan::query()
            ->where('tahun', $this->tahun)
            ->first();

        $this->dataPrediksi = $hasil?->hasil_prediksi ?? [];
        $this->analisis = $hasil?->analisis;
        $this->sumber = $hasil?->sumber;
    }

    /**
     * Generate prediksi pendapatan menggunakan Gemini AI.
     */
    public function ambilPrediksi(): void
    {
        $this->sedangMemproses = true;
        $this->error = null;

        try {
            $tahunAktual = $this->getTahunAktual();
            $tahunTarget = $this->getTahunPrediksi();

            $bulanMusim = array_merge(
                ...array_values($this->musim)
            );

            $totalHistoris = $this->hitungPendapatan(
                $tahunAktual,
                $bulanMusim
            );

            if ($totalHistoris <= 0) {
                throw new \RuntimeException(
                    "Belum tersedia data pendapatan terverifikasi tahun {$tahunAktual} untuk dianalisis."
                );
            }

            $hasil = app(PrediksiPendapatanService::class)
                ->generate($tahunTarget);

            $this->dataPrediksi = $hasil['prediksi'] ?? [];
            $this->analisis = $hasil['analisis'] ?? null;
            $this->sumber = $hasil['sumber'] ?? null;

            if (empty($this->dataPrediksi)) {
                throw new \RuntimeException(
                    'Data prediksi pendapatan tidak berhasil dibuat.'
                );
            }

            $this->ambilDataAktual();

            Notification::make()
                ->title('Prediksi Pendapatan Berhasil')
                ->body(
                    "Data aktual {$tahunAktual} berhasil dianalisis untuk prediksi {$tahunTarget}."
                )
                ->success()
                ->send();

        } catch (\Throwable $e) {
            Log::error(
                'Widget Prediksi Pendapatan: ' . $e->getMessage(),
                [
                    'tahun_aktual' => $this->tahunAktual,
                    'tahun_prediksi' => $this->tahun,
                    'trace' => $e->getTraceAsString(),
                ]
            );

            $this->error = $e->getMessage();

            // Jika ada hasil lama, tetap tampilkan hasil tersebut.
            $this->muatHasilPrediksi();

            Notification::make()
                ->title('Prediksi Pendapatan Gagal')
                ->body($this->error)
                ->danger()
                ->send();

        } finally {
            $this->sedangMemproses = false;
        }
    }

    /**
     * Mengambil tahun aktual yang dipilih.
     */
    private function getTahunAktual(): int
    {
        return $this->tahunAktual ?? (int) now()->year;
    }

    /**
     * Mengambil tahun target prediksi.
     */
    private function getTahunPrediksi(): int
    {
        return $this->getTahunAktual() + 1;
    }

    /**
     * Mengambil pendapatan aktual berdasarkan empat musim.
     */
    private function ambilDataAktual(): void
    {
        $this->dataAktual = [];

        foreach ($this->musim as $namaMusim => $bulan) {
            $total = $this->hitungPendapatan(
                $this->getTahunAktual(),
                $bulan
            );

            $this->dataAktual[] = (float) $total;
        }
    }

    /**
     * Menghitung pendapatan dari pembayaran terverifikasi.
     */
    private function hitungPendapatan(
        int $tahun,
        array $bulan
    ): float {
        return (float) Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereYear('tanggal_bayar', $tahun)
            ->whereIn(
                DB::raw('MONTH(tanggal_bayar)'),
                $bulan
            )
            ->sum('nominal');
    }
}
