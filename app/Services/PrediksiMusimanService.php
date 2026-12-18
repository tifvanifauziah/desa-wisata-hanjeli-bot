<?php

namespace App\Services;

use App\Models\Pemesanan;
use App\Models\HasilPrediksiMusiman;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PrediksiMusimanService
{
    /**
     * Pengelompokan bulan berdasarkan musim.
     */
    private array $musim = [
        'Liburan Sekolah' => [6, 7],
        'Libur Lebaran' => [3, 4],
        'Libur Natal' => [12],
        'Tahun Baru' => [1],
    ];

    /**
     * Kapasitas maksimal kunjungan per hari.
     */
    private int $kapasitasPerHari = 150;

    /**
     * Persentase keterisian berdasarkan asumsi.
     */
    private array $persentaseKeterisian = [
        'Liburan Sekolah' => 0.85,
        'Libur Lebaran' => 0.95,
        'Libur Natal' => 0.90,
        'Tahun Baru' => 0.95,
    ];

    /**
     * Durasi estimasi setiap musim dalam hari.
     */
    private array $durasiMusim = [
        'Liburan Sekolah' => 7,
        'Libur Lebaran' => 7,
        'Libur Natal' => 7,
        'Tahun Baru' => 3,
    ];

    /**
     * Proses utama prediksi musiman.
     */
    public function generate(int $tahunPrediksi): array
    {
        $apiKey = config('services.gemini.api_key');

        try {
            $riwayat = [];
            $totalTahunan = [];
            $dataPerMusim = [];

            // Mengambil data historis tiga tahun sebelumnya.
            for (
                $tahun = $tahunPrediksi - 3;
                $tahun < $tahunPrediksi;
                $tahun++
            ) {
                $totalTahunan[$tahun] = $this->hitungWisatawanTahunan(
                    $tahun
                );

                foreach ($this->musim as $namaMusim => $bulan) {
                    $jumlah = $this->hitungWisatawan(
                        $tahun,
                        $bulan
                    );

                    $riwayat[] = [
                        'tahun' => $tahun,
                        'musim' => $namaMusim,
                        'jumlah_wisatawan' => $jumlah,
                    ];

                    $dataPerMusim[$namaMusim][$tahun] = $jumlah;
                }
            }

            // Memastikan tersedia data historis kunjungan.
            $tahunDenganKunjungan = array_filter(
                $totalTahunan,
                fn ($jumlah) => $jumlah > 0
            );

            if (empty($tahunDenganKunjungan)) {
                throw new RuntimeException(
                    'Belum tersedia data kunjungan dalam tiga tahun terakhir. '
                    . 'Prediksi belum dapat dibuat.'
                );
            }

            // Menghitung tren pertumbuhan tahunan.
            $trenPertumbuhan = $this->hitungTrenPertumbuhan(
                $totalTahunan
            );

            $prediksiValid = [];
            $detailPerhitungan = [];

            // Menghitung prediksi untuk setiap musim.
            foreach ($this->musim as $namaMusim => $bulan) {
                $dataHistoris = $dataPerMusim[$namaMusim] ?? [];

                $dataTersedia = array_filter(
                    $dataHistoris,
                    fn ($jumlah) => $jumlah > 0
                );

                $jumlahObservasi = count($dataTersedia);

                // Menggunakan durasi musim yang sudah ditentukan.
                $jumlahHari = $this->durasiMusim[$namaMusim] ?? 7;

                // Menghitung kapasitas maksimal selama musim.
                $kapasitasMaksimal = (
                    $this->kapasitasPerHari * $jumlahHari
                );

                $persentase = $this->persentaseKeterisian[$namaMusim]
                    ?? 0.90;

                if ($jumlahObservasi > 0) {
                    /*
                     * MUSIM DENGAN DATA HISTORIS
                     * Menggunakan rata-rata historis dan tren.
                     */
                    $rataRataMusim = array_sum($dataTersedia)
                        / $jumlahObservasi;

                    $nilaiPrediksi = (int) round(
                        $rataRataMusim * (1 + $trenPertumbuhan)
                    );

                    $metode = 'Rata-rata historis dan tren';
                    $statusData = 'Data historis tersedia';

                    $tingkatKeyakinan = $jumlahObservasi >= 2
                        ? 'Sedang'
                        : 'Rendah';

                    $estimasiKapasitas = null;

                } else {
                    /*
                     * MUSIM TANPA DATA HISTORIS
                     * Menggunakan kapasitas dan persentase keterisian.
                     */
                    $estimasiKapasitas = (
                        $this->kapasitasPerHari
                        * $persentase
                        * $jumlahHari
                    );

                    $nilaiPrediksi = (int) round(
                        $estimasiKapasitas
                    );

                    $rataRataMusim = $estimasiKapasitas;

                    $metode = 'Estimasi berdasarkan kapasitas';
                    $statusData = 'Belum ada data historis';
                    $tingkatKeyakinan = 'Rendah';
                }

                // Prediksi tidak boleh melebihi kapasitas maksimal.
                $nilaiPrediksi = min(
                    $kapasitasMaksimal,
                    max(0, $nilaiPrediksi)
                );

                $detailPerhitungan[$namaMusim] = [
                    'rata_rata_historis' => round(
                        $rataRataMusim,
                        2
                    ),
                    'tren_pertumbuhan' => round(
                        $trenPertumbuhan * 100,
                        2
                    ),
                    'metode' => $metode,
                    'jumlah_observasi' => $jumlahObservasi,
                    'jumlah_hari' => $jumlahHari,
                    'kapasitas_per_hari' => $this->kapasitasPerHari,
                    'kapasitas_maksimal' => $kapasitasMaksimal,
                    'persentase_keterisian' => round(
                        $persentase * 100,
                        2
                    ),
                    'estimasi_kapasitas' => $estimasiKapasitas,
                    'nilai_prediksi' => $nilaiPrediksi,
                ];

                $prediksiValid[] = [
                    'musim' => $namaMusim,
                    'nilai_prediksi' => $nilaiPrediksi,
                    'keterangan' => '',
                    'status_data' => $statusData,
                    'tingkat_keyakinan' => $tingkatKeyakinan,
                    'jumlah_observasi' => $jumlahObservasi,
                    'metode' => $metode,
                    'jumlah_hari' => $jumlahHari,
                    'kapasitas_per_hari' => $this->kapasitasPerHari,
                    'kapasitas_maksimal' => $kapasitasMaksimal,
                    'persentase_keterisian' => round(
                        $persentase * 100,
                        2
                    ),
                    'tren_pertumbuhan' => round(
                        $trenPertumbuhan * 100,
                        2
                    ),
                ];
            }

            /*
             * GEMINI AI
             * Gemini digunakan untuk analisis, bukan menentukan angka prediksi.
             */
            $hasilAI = [];

            $sumberPrediksi =
                'Data Historis + Tren + Estimasi Kapasitas + Asumsi Keterisian';

            if (!empty($apiKey)) {
                try {
                    $hasilAI = $this->analisisGemini(
                        $riwayat,
                        $totalTahunan,
                        $detailPerhitungan,
                        $tahunPrediksi,
                        $apiKey
                    );

                    $sumberPrediksi .= ' + Gemini AI';

                } catch (\Throwable $e) {
                    Log::warning(
                        'Gemini tidak tersedia, menggunakan analisis lokal.',
                        [
                            'tahun' => $tahunPrediksi,
                            'message' => $e->getMessage(),
                        ]
                    );

                    $hasilAI = [];
                }
            } else {
                Log::warning(
                    'Gemini API Key tidak tersedia. Menggunakan analisis lokal.'
                );
            }

            // Memasukkan keterangan Gemini jika tersedia.
            foreach ($prediksiValid as &$item) {
                $keteranganAI = collect(
                    $hasilAI['prediksi'] ?? []
                )->firstWhere(
                    'musim',
                    $item['musim']
                );

                if (
                    is_array($keteranganAI) &&
                    !empty($keteranganAI['keterangan'])
                ) {
                    $item['keterangan'] = $keteranganAI['keterangan'];

                } elseif (
                    $item['metode'] === 'Estimasi berdasarkan kapasitas'
                ) {
                    $item['keterangan'] =
                        'Estimasi menggunakan kapasitas maksimal '
                        . $item['kapasitas_per_hari']
                        . ' wisatawan per hari selama '
                        . $item['jumlah_hari']
                        . ' hari, dengan asumsi keterisian '
                        . $item['persentase_keterisian'] . '%.';

                } else {
                    $item['keterangan'] =
                        'Dihitung berdasarkan rata-rata kunjungan historis '
                        . 'dan tren pertumbuhan.';
                }
            }

            unset($item);

            // Menghitung jumlah data historis yang tersedia.
            $jumlahDataHistoris = collect($riwayat)
                ->where('jumlah_wisatawan', '>', 0)
                ->count();

            // Mengambil analisis Gemini.
            $analisis = $hasilAI['analisis'] ?? '';

            // Jika Gemini gagal, gunakan analisis lokal.
            if (empty(trim($analisis))) {
                $analisis = $this->buatAnalisisLokal(
                    $detailPerhitungan
                );
            }

            $analisis = trim($analisis);

            // Membatasi analisis maksimal dua kalimat.
            $kalimat = preg_split(
                '/(?<=[.!?])\s+/',
                $analisis,
                3,
                PREG_SPLIT_NO_EMPTY
            );

            $analisis = implode(
                ' ',
                array_slice($kalimat, 0, 2)
            );

            // Simpan atau perbarui hasil prediksi.
            $dataTersimpan = HasilPrediksiMusiman::updateOrCreate(
                ['tahun' => $tahunPrediksi],
                [
                    'hasil_prediksi' => $prediksiValid,
                    'analisis' => $analisis,
                    'jumlah_data_historis' => $jumlahDataHistoris,
                    'sumber' => $sumberPrediksi,
                ]
            );

            return [
                'tahun' => $dataTersimpan->tahun,
                'prediksi' => $dataTersimpan->hasil_prediksi,
                'analisis' => $dataTersimpan->analisis,
                'jumlah_data_historis' =>
                    $dataTersimpan->jumlah_data_historis,
                'sumber' => $dataTersimpan->sumber,
            ];

        } catch (\Throwable $e) {
            Log::error('Gagal Prediksi Musiman', [
                'tahun' => $tahunPrediksi,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Menghitung tren pertumbuhan dari total kunjungan tahunan.
     */
    private function hitungTrenPertumbuhan(
        array $totalTahunan
    ): float {
        ksort($totalTahunan);

        $tren = [];

        $tahunSebelumnya = null;
        $jumlahSebelumnya = null;

        foreach ($totalTahunan as $tahun => $jumlah) {
            if (
                $tahunSebelumnya !== null &&
                $jumlahSebelumnya > 0
            ) {
                $pertumbuhan = (
                    $jumlah - $jumlahSebelumnya
                ) / $jumlahSebelumnya;

                $tren[] = $pertumbuhan;
            }

            $tahunSebelumnya = $tahun;
            $jumlahSebelumnya = $jumlah;
        }

        if (empty($tren)) {
            return 0;
        }

        $rataRataTren = array_sum($tren) / count($tren);

        // Membatasi tren agar tidak terlalu ekstrem.
        return max(-0.30, min(0.30, $rataRataTren));
    }

    /**
     * Analisis otomatis jika Gemini tidak tersedia.
     */
    private function buatAnalisisLokal(
        array $detailPerhitungan
    ): string {
        $jumlahMusimTanpaData = collect($detailPerhitungan)
            ->where('metode', 'Estimasi berdasarkan kapasitas')
            ->count();

        if ($jumlahMusimTanpaData === 4) {
            return 'Seluruh musim menggunakan estimasi berdasarkan kapasitas '
                . '150 wisatawan per hari dan asumsi persentase keterisian. '
                . 'Hasil prediksi memiliki tingkat keyakinan rendah '
                . 'karena data historis per musim belum tersedia.';
        }

        if ($jumlahMusimTanpaData > 0) {
            return $jumlahMusimTanpaData
                . ' musim menggunakan estimasi berdasarkan kapasitas, '
                . 'sedangkan musim lainnya dihitung dari data historis. '
                . 'Hasil estimasi perlu dievaluasi menggunakan data kunjungan berikutnya.';
        }

        return 'Prediksi dihitung berdasarkan rata-rata kunjungan historis '
            . 'dan tren pertumbuhan. Hasil prediksi tetap dibatasi oleh kapasitas '
            . 'maksimal kunjungan selama periode musim.';
    }

    /**
     * Menghitung jumlah wisatawan berdasarkan musim.
     */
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

    /**
     * Menghitung total wisatawan dalam satu tahun.
     */
    private function hitungWisatawanTahunan(
        int $tahun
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
                $tahun
            ) {
                $query->whereYear('tanggal', $tahun);
            })
            ->sum('jumlah_wisatawan');
    }

    /**
     * Mengirim data ke Gemini untuk mendapatkan analisis.
     */
    private function analisisGemini(
        array $riwayat,
        array $totalTahunan,
        array $detailPerhitungan,
        int $tahunPrediksi,
        string $apiKey
    ): array {
        $prompt = $this->buatPrompt(
            $riwayat,
            $totalTahunan,
            $detailPerhitungan,
            $tahunPrediksi
        );

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key='
            . $apiKey;

        $response = Http::timeout(90)
            ->retry(2, 1000)
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.2,
                    'maxOutputTokens' => 2048,
                ],
            ]);

        if (!$response->successful()) {
            Log::error('Gemini Prediksi Musiman Error', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            throw new RuntimeException(
                'Gemini gagal memproses analisis. HTTP '
                . $response->status()
            );
        }

        $teks = $response->json(
            'candidates.0.content.parts.0.text'
        );

        if (!is_string($teks) || trim($teks) === '') {
            throw new RuntimeException(
                'Gemini tidak memberikan hasil analisis.'
            );
        }

        $hasil = json_decode($teks, true);

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_array($hasil)
        ) {
            Log::error('JSON Analisis Musiman Tidak Valid', [
                'response' => $teks,
            ]);

            throw new RuntimeException(
                'Format hasil analisis Gemini tidak valid.'
            );
        }

        return $hasil;
    }

    /**
     * Membuat prompt untuk Gemini.
     */
    private function buatPrompt(
        array $riwayat,
        array $totalTahunan,
        array $detailPerhitungan,
        int $tahunPrediksi
    ): string {
        return
            "Kamu adalah analis data pariwisata.\n\n"

            . "Tugas: analisis hasil perhitungan prediksi kunjungan "
            . "wisatawan tahun {$tahunPrediksi}.\n\n"

            . "DATA HISTORIS PER MUSIM:\n"
            . json_encode(
                $riwayat,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
            . "\n\n"

            . "TOTAL KUNJUNGAN PER TAHUN:\n"
            . json_encode(
                $totalTahunan,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
            . "\n\n"

            . "HASIL PERHITUNGAN SISTEM:\n"
            . json_encode(
                $detailPerhitungan,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
            . "\n\n"

            . "Ketentuan:\n"
            . "1. Angka prediksi telah dihitung sistem dan tidak boleh diubah.\n"
            . "2. Analisis harus berdasarkan data yang diberikan.\n"
            . "3. Jangan mengarang data historis atau tren pertumbuhan.\n"
            . "4. Kapasitas maksimal adalah 150 wisatawan per hari.\n"
            . "5. Durasi Liburan Sekolah adalah 7 hari.\n"
            . "6. Durasi Libur Lebaran adalah 7 hari.\n"
            . "7. Durasi Libur Natal adalah 7 hari.\n"
            . "8. Durasi Tahun Baru adalah 3 hari.\n"
            . "9. Persentase keterisian merupakan asumsi estimasi.\n"
            . "10. Jika data terbatas, jelaskan keterbatasannya.\n"
            . "11. Buat keterangan singkat untuk setiap musim.\n"
            . "12. Analisis keseluruhan maksimal dua kalimat.\n"
            . "13. Gunakan bahasa Indonesia sederhana dan mudah dipahami.\n\n"

            . "Kembalikan HANYA JSON valid dengan struktur:\n"
            . "{\n"
            . '  "prediksi": [' . "\n"
            . "    {\n"
            . '      "musim": "Liburan Sekolah",' . "\n"
            . '      "keterangan": "Keterangan singkat."' . "\n"
            . "    }\n"
            . "  ],\n"
            . '  "analisis": "Analisis singkat maksimal dua kalimat."' . "\n"
            . "}";
    }
}
