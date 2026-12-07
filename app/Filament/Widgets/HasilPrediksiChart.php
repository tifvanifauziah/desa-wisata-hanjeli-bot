<?php

namespace App\Filament\Widgets;

use App\Models\HasilPrediksiSdg;
use App\Models\IndikatorSdg;
use App\Models\PengukuranSdg;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class HasilPrediksiChart extends Widget
{
    protected string $view = 'Filament.widgets.hasil-prediksi-chart';

    protected int | string | array $columnSpan = 'full';

    // Input tahun yang diketik pengguna
    public string $tahun = '';

    /**
     * Mengambil data untuk grafik pengukuran dan prediksi SDGs.
     */
    protected function getViewData(): array
    {
        // Validasi input tahun: hanya menerima 4 digit angka
        $tahunValid = preg_match('/^\d{4}$/', $this->tahun)
            ? (int) $this->tahun
            : null;

        // Ambil data pengukuran aktual bulanan
        $pengukuran = PengukuranSdg::query()
            ->where('jenis_periode', 'bulanan')
            ->whereNotNull('bulan')
            ->when(
                $tahunValid,
                fn ($query) => $query->where('tahun', $tahunValid)
            )
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get()
            ->groupBy('id_indikator');

        // Ambil seluruh hasil prediksi
        $hasilPrediksi = HasilPrediksiSdg::query()
            ->orderBy('id_indikator')
            ->orderBy('id_prediksi')
            ->get()
            ->groupBy('id_indikator');

        // Gabungkan ID indikator aktual dan prediksi
        $indikatorIds = $pengukuran->keys()
            ->merge($hasilPrediksi->keys())
            ->unique()
            ->values();

        // Ambil nama indikator
        $namaIndikator = IndikatorSdg::query()
            ->whereIn('id_indikator', $indikatorIds)
            ->pluck('nama_indikator', 'id_indikator');

        $grafik = [];

        foreach ($indikatorIds as $idIndikator) {

            $dataAktual = $pengukuran->get($idIndikator, collect());

            $dataPrediksi = $hasilPrediksi->get($idIndikator, collect());

            // Susun data aktual berdasarkan periode
            $aktual = [];

            foreach ($dataAktual as $item) {
                $periode = sprintf(
                    '%04d-%02d',
                    $item->tahun,
                    $item->bulan
                );

                $aktual[$periode] = (float) $item->nilai;
            }

            // Susun data prediksi berdasarkan periode
            $prediksi = [];

            foreach ($dataPrediksi as $item) {
                try {
                    $tanggal = $this->parsePeriode($item->periode);

                    // Filter prediksi berdasarkan tahun yang diketik
                    if (
                        $tahunValid !== null &&
                        $tanggal->year !== $tahunValid
                    ) {
                        continue;
                    }

                    $periode = $tanggal->format('Y-m');

                    $prediksi[$periode] = (float) $item->nilai_prediksi;

                } catch (\Throwable $e) {
                    report($e);
                    continue;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Gabungkan seluruh periode aktual dan prediksi
            |--------------------------------------------------------------------------
            */

            if ($tahunValid !== null) {

                // Jika tahun dipilih, tampilkan seluruh 12 bulan
                $semuaPeriode = collect();

                for ($bulan = 1; $bulan <= 12; $bulan++) {
                    $semuaPeriode->push(
                        sprintf('%04d-%02d', $tahunValid, $bulan)
                    );
                }

            } else {

                // Jika tahun kosong, tampilkan periode yang memiliki data
                $semuaPeriode = collect(array_keys($aktual))
                    ->merge(array_keys($prediksi))
                    ->unique()
                    ->sort()
                    ->values();
            }

            /*
            |--------------------------------------------------------------------------
            | Siapkan titik grafik
            |--------------------------------------------------------------------------
            */

            $points = [];

            foreach ($semuaPeriode as $periode) {

                $tanggal = Carbon::createFromFormat('!Y-m', $periode);

                $points[] = [
                    'periode' => $tanggal->translatedFormat('M Y'),

                    'aktual' => $aktual[$periode] ?? null,

                    'prediksi' => $prediksi[$periode] ?? null,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Masukkan data indikator ke grafik
            |--------------------------------------------------------------------------
            */

            $grafik[] = [
                'nama' => $namaIndikator->get($idIndikator)
                    ?? 'Indikator #' . $idIndikator,

                'points' => $points,

                // Menghitung jumlah data aktual yang tersedia
                'jumlah_aktual' => count($aktual),

                // Menghitung jumlah data prediksi yang tersedia
                'jumlah_prediksi' => count($prediksi),
            ];
        }

        return [
            'grafik' => $grafik,
        ];
    }

    /**
     * Mengubah format periode menjadi objek Carbon.
     * Mendukung format YYYY-MM dan nama bulan lengkap.
     */
    private function parsePeriode(string $periode): Carbon
    {
        $periode = trim($periode);

        // Format 2027-03
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            return Carbon::createFromFormat('!Y-m', $periode);
        }

        // Format nama bulan, misalnya Maret 2027 atau March 2027
        $tanggal = Carbon::createFromLocaleFormat(
            '!F Y',
            app()->getLocale(),
            $periode
        );

        if ($tanggal !== false) {
            return $tanggal;
        }

        throw new \InvalidArgumentException(
            'Format periode tidak dikenali: ' . $periode
        );
    }
}
