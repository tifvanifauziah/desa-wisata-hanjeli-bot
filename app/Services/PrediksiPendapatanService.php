<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\HasilPrediksiPendapatan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PrediksiPendapatanService
{
    private array $musim = [
        'Liburan Sekolah' => [6, 7],
        'Libur Lebaran' => [3, 4],
        'Libur Natal' => [12],
        'Tahun Baru' => [1],
    ];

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
                $totalTahunan[$tahun] =
                    $this->hitungPendapatanTahunan($tahun);

                foreach ($this->musim as $namaMusim => $bulan) {
                    $jumlah = $this->hitungPendapatanMusiman(
                        $tahun,
                        $bulan
                    );

                    $dataPerMusim[$namaMusim][$tahun] = $jumlah;

                    $riwayat[] = [
                        'tahun' => $tahun,
                        'musim' => $namaMusim,
                        'pendapatan' => $jumlah,
                    ];
                }
            }

            $tahunDenganPendapatan = array_filter(
                $totalTahunan,
                fn ($jumlah) => $jumlah > 0
            );

            if (empty($tahunDenganPendapatan)) {
                throw new RuntimeException(
                    'Belum tersedia pembayaran terverifikasi dalam tiga tahun terakhir. Prediksi belum dapat dibuat.'
                );
            }

            // Menghitung tren pertumbuhan tahunan.
            $trenPertumbuhan = $this->hitungTrenPertumbuhan(
                $totalTahunan
            );

            /*
             * Menghitung rata-rata pendapatan tahunan
             * dari tahun yang memiliki pendapatan terverifikasi.
             *
             * Digunakan untuk estimasi musim yang belum memiliki
             * data historis khusus.
             */
            $rataRataTahunan = array_sum($tahunDenganPendapatan)
                / count($tahunDenganPendapatan);

            $rataRataBulanan = $rataRataTahunan / 12;

            $prediksiValid = [];
            $detailPerhitungan = [];

            // Menghitung prediksi setiap musim.
            foreach ($this->musim as $namaMusim => $bulan) {
                $dataHistoris = $dataPerMusim[$namaMusim] ?? [];

                $dataTersedia = array_filter(
                    $dataHistoris,
                    fn ($jumlah) => $jumlah > 0
                );

                $jumlahObservasi = count($dataTersedia);

                if ($jumlahObservasi > 0) {

                    /*
                     * Jika tersedia data historis musim,
                     * gunakan rata-rata historis dan tren.
                     */
                    $rataRata = array_sum($dataTersedia)
                        / $jumlahObservasi;

                    $nilaiPrediksi = (int) round(
                        $rataRata * (1 + $trenPertumbuhan)
                    );

                    $metode = 'Rata-rata historis dan tren';
                    $statusData = 'Data historis tersedia';

                    $tingkatKeyakinan = $jumlahObservasi >= 2
                        ? 'Sedang'
                        : 'Rendah';

                } else {

                    /*
                     * Jika belum tersedia data historis musim,
                     * gunakan rata-rata pendapatan tahunan / 12,
                     * dikalikan jumlah bulan musim tersebut.
                     */
                    $rataRata = $rataRataBulanan
                        * count($bulan);

                    $nilaiPrediksi = (int) round(
                        $rataRata * (1 + $trenPertumbuhan)
                    );

                    $metode = 'Estimasi rata-rata pendapatan bulanan tahunan';
                    $statusData = 'Belum ada data historis';
                    $tingkatKeyakinan = 'Rendah';
                }

                $nilaiPrediksi = max(0, $nilaiPrediksi);

                $detailPerhitungan[$namaMusim] = [
                    'rata_rata_historis' => round($rataRata, 2),
                    'jumlah_observasi' => $jumlahObservasi,
                    'tren_pertumbuhan' => round(
                        $trenPertumbuhan * 100,
                        2
                    ),
                    'metode' => $metode,
                    'nilai_prediksi' => $nilaiPrediksi,
                    'tingkat_keyakinan' => $tingkatKeyakinan,
                ];

                $prediksiValid[] = [
                    'musim' => $namaMusim,
                    'nilai_prediksi' => $nilaiPrediksi,
                    'keterangan' => '',
                    'status_data' => $statusData,
                    'tingkat_keyakinan' => $tingkatKeyakinan,
                    'jumlah_observasi' => $jumlahObservasi,
                    'metode' => $metode,
                    'tren_pertumbuhan' => round(
                        $trenPertumbuhan * 100,
                        2
                    ),
                ];
            }

            /*
             * GEMINI AI
             * Gemini hanya menganalisis hasil perhitungan sistem.
             */
            $hasilAI = [];

            $sumberPrediksi = 'Data Historis + Tren Pertumbuhan';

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

            // Memasukkan keterangan Gemini untuk setiap musim.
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
                    $item['keterangan'] =
                        $keteranganAI['keterangan'];

                } elseif (
                    $item['status_data'] === 'Belum ada data historis'
                ) {
                    $item['keterangan'] =
                        'Menggunakan estimasi berdasarkan rata-rata pendapatan tahunan dibagi 12 bulan dan disesuaikan dengan tren pertumbuhan. Tingkat keyakinan rendah karena belum tersedia data khusus untuk musim ini.';

                } else {
                    $item['keterangan'] =
                        'Dihitung berdasarkan rata-rata pendapatan historis musim dan tren pertumbuhan tahunan.';
                }
            }

            unset($item);

            // Menghitung jumlah observasi historis.
            $jumlahDataHistoris = collect($riwayat)
                ->where('pendapatan', '>', 0)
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

            // Menyimpan hasil prediksi.
            $dataTersimpan = HasilPrediksiPendapatan::updateOrCreate(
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
            Log::error('Gagal Prediksi Pendapatan Musiman', [
                'tahun' => $tahunPrediksi,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Menghitung pendapatan berdasarkan musim.
     */
    private function hitungPendapatanMusiman(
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

    /**
     * Menghitung total pendapatan tahunan.
     */
    private function hitungPendapatanTahunan(
        int $tahun
    ): float {
        return (float) Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereYear('tanggal_bayar', $tahun)
            ->sum('nominal');
    }

    /**
     * Menghitung tren pertumbuhan tahunan.
     */
    private function hitungTrenPertumbuhan(
        array $totalTahunan
    ): float {
        ksort($totalTahunan);

        // Hanya menggunakan tahun dengan pendapatan positif.
        $dataValid = array_filter(
            $totalTahunan,
            fn ($jumlah) => $jumlah > 0
        );

        if (count($dataValid) < 2) {
            return 0;
        }

        $tren = [];

        $tahunSebelumnya = null;
        $jumlahSebelumnya = null;

        foreach ($dataValid as $tahun => $jumlah) {
            if (
                $tahunSebelumnya !== null &&
                $jumlahSebelumnya > 0
            ) {
                $selisihTahun = $tahun - $tahunSebelumnya;

                $pertumbuhan = (
                    ($jumlah / $jumlahSebelumnya)
                    ** (1 / $selisihTahun)
                ) - 1;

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
     * Analisis lokal jika Gemini tidak tersedia.
     */
    private function buatAnalisisLokal(
        array $detailPerhitungan
    ): string {
        $jumlahMusimTanpaData = collect($detailPerhitungan)
            ->where(
                'metode',
                'Estimasi rata-rata pendapatan bulanan tahunan'
            )
            ->count();

        if ($jumlahMusimTanpaData === 4) {
            return 'Seluruh musim menggunakan estimasi rata-rata pendapatan tahunan karena data historis per musim belum tersedia. Hasil prediksi memiliki tingkat keyakinan rendah dan perlu dievaluasi menggunakan data pembayaran berikutnya.';
        }

        if ($jumlahMusimTanpaData > 0) {
            return $jumlahMusimTanpaData
                . ' musim menggunakan estimasi rata-rata pendapatan tahunan, sedangkan musim lainnya dihitung berdasarkan rata-rata historis dan tren pertumbuhan. Hasil estimasi perlu dievaluasi menggunakan data pembayaran berikutnya.';
        }

        return 'Prediksi pendapatan dihitung berdasarkan rata-rata pendapatan historis dan tren pertumbuhan. Hasil prediksi menggambarkan estimasi pendapatan pada masing-masing musim.';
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
            Log::error('Gemini Prediksi Pendapatan Error', [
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
            Log::error('JSON Analisis Pendapatan Tidak Valid', [
                'response' => $teks,
            ]);

            throw new RuntimeException(
                'Format hasil analisis Gemini tidak valid.'
            );
        }

        return $hasil;
    }

    /**
     * Membuat prompt Gemini.
     */
    private function buatPrompt(
        array $riwayat,
        array $totalTahunan,
        array $detailPerhitungan,
        int $tahunPrediksi
    ): string {
        return
            "Kamu adalah analis data keuangan pariwisata.\n\n"

            . "Tugas: analisis hasil perhitungan prediksi pendapatan "
            . "wisata tahun {$tahunPrediksi} berdasarkan empat musim.\n\n"

            . "DATA HISTORIS PENDAPATAN PER MUSIM:\n"
            . json_encode(
                $riwayat,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
            . "\n\n"

            . "TOTAL PENDAPATAN PER TAHUN:\n"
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
            . "1. Angka prediksi telah dihitung oleh sistem dan tidak boleh diubah.\n"
            . "2. Analisis harus berdasarkan data yang diberikan.\n"
            . "3. Jangan mengarang nominal pendapatan atau data historis.\n"
            . "4. Data pendapatan hanya berasal dari pembayaran terverifikasi.\n"
            . "5. Analisis harus membahas empat musim: Liburan Sekolah, Libur Lebaran, Libur Natal, dan Tahun Baru.\n"
            . "6. Bandingkan pendapatan historis antar musim jika datanya tersedia.\n"
            . "7. Jelaskan musim dengan pendapatan tertinggi dan terendah berdasarkan data.\n"
            . "8. Perhatikan tren pertumbuhan dan jumlah observasi setiap musim.\n"
            . "9. Jika data historis musim tidak tersedia, jelaskan bahwa hasil merupakan estimasi berdasarkan rata-rata pendapatan tahunan dengan tingkat keyakinan rendah.\n"
            . "10. Buat keterangan singkat untuk setiap musim.\n"
            . "11. Analisis keseluruhan maksimal dua kalimat.\n"
            . "12. Gunakan bahasa Indonesia sederhana dan mudah dipahami.\n\n"

            . "Kembalikan HANYA JSON valid dengan struktur:\n"
            . "{\n"
            . '  "prediksi": [' . "\n"
            . "    {\n"
            . '      "musim": "Liburan Sekolah",' . "\n"
            . '      "keterangan": "Keterangan analisis pendapatan musim ini berdasarkan data historis."' . "\n"
            . "    },\n"
            . "    {\n"
            . '      "musim": "Libur Lebaran",' . "\n"
            . '      "keterangan": "Keterangan analisis pendapatan musim ini berdasarkan data historis."' . "\n"
            . "    },\n"
            . "    {\n"
            . '      "musim": "Libur Natal",' . "\n"
            . '      "keterangan": "Keterangan analisis pendapatan musim ini berdasarkan data historis."' . "\n"
            . "    },\n"
            . "    {\n"
            . '      "musim": "Tahun Baru",' . "\n"
            . '      "keterangan": "Keterangan analisis pendapatan musim ini berdasarkan data historis."' . "\n"
            . "    }\n"
            . "  ],\n"
            . '  "analisis": "Analisis keseluruhan maksimal dua kalimat."' . "\n"
            . "}";
    }
}
