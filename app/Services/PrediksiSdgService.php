<?php

namespace App\Services;

use App\Models\PengukuranSdg;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;

class PrediksiSdgService
{
    /**
     * Menghasilkan prediksi beberapa bulan menggunakan Gemini AI.
     */
    public function hitungBeberapaBulan(
        int $idIndikator,
        string $periodeAwal,
        int $jumlahBulanPrediksi = 3
    ): array {

        // 1. Validasi jumlah bulan prediksi.
        if (! in_array($jumlahBulanPrediksi, [1, 3, 6, 12], true)) {
            throw new InvalidArgumentException(
                'Jumlah bulan prediksi tidak valid.'
            );
        }

        // 2. Validasi format periode.
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periodeAwal)) {
            throw new InvalidArgumentException(
                'Format periode prediksi tidak valid.'
            );
        }

        $tanggalAwal = Carbon::createFromFormat('!Y-m', $periodeAwal);

        // 3. Ambil seluruh data aktual bulanan secara kronologis.
        $dataAktual = PengukuranSdg::query()
            ->where('id_indikator', $idIndikator)
            ->where('jenis_periode', 'bulanan')
            ->whereNotNull('bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // 4. Minimal membutuhkan 3 data aktual.
        if ($dataAktual->count() < 3) {
            throw new InvalidArgumentException(
                'Prediksi membutuhkan minimal 3 bulan data aktual.'
            );
        }

        $pengukuranTerakhir = $dataAktual->last();

        $tanggalTerakhir = Carbon::create(
            (int) $pengukuranTerakhir->tahun,
            (int) $pengukuranTerakhir->bulan,
            1
        );

        // 5. Pastikan prediksi dimulai setelah data aktual terakhir.
        $periodeSeharusnya = $tanggalTerakhir->copy()->addMonth();

        if (! $tanggalAwal->isSameMonth($periodeSeharusnya)) {
            throw new InvalidArgumentException(
                'Periode awal prediksi harus satu bulan setelah data aktual terakhir, yaitu ' .
                $periodeSeharusnya->format('Y-m') . '.'
            );
        }

        // 6. Susun data historis untuk Gemini.
        $riwayat = [];

        foreach ($dataAktual as $pengukuran) {
            $riwayat[] = [
                'periode' => sprintf(
                    '%04d-%02d',
                    $pengukuran->tahun,
                    $pengukuran->bulan
                ),
                'nilai' => (float) $pengukuran->nilai,
            ];
        }

        // 7. Periksa API Key.
        $apiKey = config('services.gemini.api_key');

        if (empty($apiKey)) {
            throw new RuntimeException(
                'Gemini API Key belum dikonfigurasi.'
            );
        }

        // 8. Tentukan seluruh periode prediksi.
        $periodePrediksi = [];

        for ($i = 0; $i < $jumlahBulanPrediksi; $i++) {
            $periodePrediksi[] = $tanggalAwal
                ->copy()
                ->addMonths($i)
                ->format('Y-m');
        }

        // 9. Buat prompt Gemini.
        $prompt = $this->buatPrompt(
            $riwayat,
            $periodePrediksi
        );

        // 10. Endpoint Gemini AI.
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=' . $apiKey;

        // 11. Payload Gemini.
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],

            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.2,

                // Memberikan ruang token lebih besar untuk 12 bulan.
                'maxOutputTokens' => 4096,
            ],
        ];

        // 12. Kirim permintaan ke Gemini.
        $response = $this->kirimPermintaanGemini(
            $url,
            $payload
        );

        // 13. Periksa alasan Gemini menghentikan respons.
        $finishReason = $response->json(
            'candidates.0.finishReason'
        );

        if ($finishReason === 'MAX_TOKENS') {
            Log::error('Gemini prediction response truncated', [
                'jumlah_bulan' => $jumlahBulanPrediksi,
                'finish_reason' => $finishReason,
            ]);

            throw new RuntimeException(
                'Respons Gemini terpotong karena batas token. Silakan coba kembali.'
            );
        }

        // 14. Ambil jawaban Gemini.
        $teksJawaban = $response->json(
            'candidates.0.content.parts.0.text'
        );

        if (
            ! is_string($teksJawaban) ||
            trim($teksJawaban) === ''
        ) {
            Log::error('Gemini returned empty prediction', [
                'response' => $response->json(),
            ]);

            throw new RuntimeException(
                'Gemini tidak memberikan hasil prediksi.'
            );
        }

        // 15. Decode JSON.
        $hasil = json_decode($teksJawaban, true);

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            ! isset($hasil['prediksi']) ||
            ! is_array($hasil['prediksi'])
        ) {
            Log::error('Invalid Gemini prediction JSON', [
                'response_text' => $teksJawaban,
                'jumlah_bulan' => $jumlahBulanPrediksi,
            ]);

            throw new RuntimeException(
                'Format JSON hasil prediksi dari Gemini tidak valid.'
            );
        }

        // 16. Pastikan jumlah hasil sesuai permintaan.
        if (count($hasil['prediksi']) !== $jumlahBulanPrediksi) {
            throw new RuntimeException(
                'Jumlah periode prediksi dari Gemini tidak sesuai permintaan. Diminta ' .
                $jumlahBulanPrediksi . ' bulan, tetapi diterima ' .
                count($hasil['prediksi']) . ' bulan.'
            );
        }

        // 17. Validasi setiap hasil prediksi.
        $hasilPrediksi = [];

        foreach ($periodePrediksi as $index => $periode) {

            $item = $hasil['prediksi'][$index] ?? null;

            if (
                ! is_array($item) ||
                ($item['periode'] ?? null) !== $periode ||
                ! isset($item['nilai_prediksi']) ||
                ! is_numeric($item['nilai_prediksi'])
            ) {
                throw new RuntimeException(
                    'Data prediksi untuk periode ' . $periode .
                    ' tidak valid.'
                );
            }

            $nilai = (float) $item['nilai_prediksi'];

            if (! is_finite($nilai) || $nilai < 0) {
                throw new RuntimeException(
                    'Nilai prediksi untuk periode ' . $periode .
                    ' tidak valid.'
                );
            }

            // 18. Susun hasil dengan format database.
            $hasilPrediksi[] = [
                'periode' => Carbon::createFromFormat(
                    '!Y-m',
                    $periode
                )->translatedFormat('F Y'),

                'nilai_prediksi' => round($nilai, 2),

                'keterangan' => $item['keterangan']
                    ?? 'Estimasi menggunakan Gemini AI berdasarkan analisis data historis bulanan.',
            ];
        }

        return $hasilPrediksi;
    }

    /**
     * Mengirim permintaan ke Gemini dan mencoba ulang
     * jika terjadi gangguan sementara.
     */
    private function kirimPermintaanGemini(
        string $url,
        array $payload
    ): Response {

        $maksimalPercobaan = 3;

        $statusYangBisaDiulang = [
            429,
            500,
            502,
            503,
            504,
        ];

        for (
            $percobaan = 1;
            $percobaan <= $maksimalPercobaan;
            $percobaan++
        ) {

            try {

                $response = Http::timeout(90)
                    ->post($url, $payload);

            } catch (ConnectionException $e) {

                Log::warning('Gemini connection attempt failed', [
                    'percobaan' => $percobaan,
                    'pesan' => $e->getMessage(),
                ]);

                if ($percobaan === $maksimalPercobaan) {
                    throw new RuntimeException(
                        'Tidak dapat terhubung ke Gemini API setelah 3 percobaan. Periksa koneksi internet.',
                        0,
                        $e
                    );
                }

                sleep(2);

                continue;
            }

            if ($response->successful()) {
                return $response;
            }

            $status = $response->status();

            if (
                in_array($status, $statusYangBisaDiulang, true) &&
                $percobaan < $maksimalPercobaan
            ) {

                Log::warning(
                    'Gemini API temporary error, retrying',
                    [
                        'status' => $status,
                        'percobaan' => $percobaan,
                        'response' => $response->json(),
                    ]
                );

                sleep(2);

                continue;
            }

            Log::error('Gemini API prediction error', [
                'status' => $status,
                'percobaan' => $percobaan,
                'response' => $response->json(),
            ]);

            throw new RuntimeException(
                'Gemini API gagal memproses prediksi. HTTP ' .
                $status . '.'
            );
        }

        throw new RuntimeException(
            'Gemini API gagal memberikan respons setelah beberapa percobaan.'
        );
    }

    /**
     * Membuat instruksi analisis untuk Gemini.
     */
    private function buatPrompt(
        array $riwayat,
        array $periodePrediksi
    ): string {

        return
            "Kamu adalah asisten analisis data untuk monitoring SDGs pariwisata.\n\n" .

            "Tugas:\n" .
            "Analisis data historis bulanan dan buat estimasi nilai untuk periode berikutnya.\n\n" .

            "Data historis:\n" .
            json_encode($riwayat, JSON_PRETTY_PRINT) . "\n\n" .

            "Periode yang harus diprediksi:\n" .
            json_encode($periodePrediksi, JSON_PRETTY_PRINT) . "\n\n" .

            "Ketentuan:\n" .
            "1. Gunakan pola perubahan nilai historis sebagai bahan analisis.\n" .
            "2. Jangan menggunakan metode Moving Average.\n" .
            "3. Jangan mencampurkan data tahunan dengan data bulanan.\n" .
            "4. Jangan mengarang data historis.\n" .
            "5. Hasil prediksi harus berupa angka nonnegatif.\n" .
            "6. Prediksi setiap periode harus mengikuti urutan periode yang diminta.\n" .
            "7. Jelaskan secara singkat dasar estimasi pada setiap periode.\n" .
            "8. Jika data historis terlalu terbatas, akui keterbatasannya dalam keterangan.\n" .
            "9. WAJIB menghasilkan seluruh periode yang diminta, tanpa ada yang terlewat.\n" .
            "10. Jangan mengurangi jumlah periode meskipun permintaan mencapai 12 bulan.\n" .
            "11. Setiap periode harus memiliki satu nilai prediksi dan satu keterangan.\n\n" .

            "Kembalikan HANYA JSON valid dengan struktur berikut:\n" .
            "{\n" .
            '  "prediksi": [' . "\n" .
            "    {\n" .
            '      "periode": "2027-03",' . "\n" .
            '      "nilai_prediksi": 100,' . "\n" .
            '      "keterangan": "Penjelasan singkat estimasi dan keterbatasan data."' . "\n" .
            "    }\n" .
            "  ]\n" .
            "}\n";
    }

    /**
     * Fungsi prediksi satu bulan.
     */
    public function hitung(
        int $idIndikator,
        string $periode
    ): array {

        $hasil = $this->hitungBeberapaBulan(
            $idIndikator,
            $periode,
            1
        );

        return [
            'nilai_prediksi' => $hasil[0]['nilai_prediksi'],
            'keterangan' => $hasil[0]['keterangan'],
        ];
    }
}
