<?php

namespace App\Services;

use App\Models\IndikatorSdg;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\PengukuranSdg;
use App\Models\Mitra;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class PengukuranSdgService
{
    private const INDIKATOR_MITRA = 'jumlah kerja sama dengan mitra lokal';

    /**
     * Mencari ID indikator dari namanya, karena ID di setiap
     * database bisa berbeda. Null jika indikator belum dibuat.
     */
    private function cariIdIndikator(string $namaIndikator): ?int
    {
        return IndikatorSdg::query()
            ->where('nama_indikator', 'like', '%' . $namaIndikator . '%')
            ->orderBy('id_indikator')
            ->value('id_indikator');
    }

    /**
     * Menghitung nilai indikator berdasarkan periode.
     */
    public function hitung(
        int $idIndikator,
        string $jenisPeriode,
        int $tahun,
        ?int $bulan = null
    ): array {
        if (!in_array($jenisPeriode, ['bulanan', 'tahunan'])) {
            throw ValidationException::withMessages([
                'data.jenis_periode' => 'Jenis periode tidak valid.',
            ]);
        }

        if (
            $jenisPeriode === 'bulanan' &&
            ($bulan === null || $bulan < 1 || $bulan > 12)
        ) {
            throw ValidationException::withMessages([
                'data.bulan' => 'Silakan pilih bulan pengukuran.',
            ]);
        }

        $indikator = IndikatorSdg::findOrFail($idIndikator);

        $tanggalMulai = $jenisPeriode === 'bulanan'
            ? Carbon::create($tahun, $bulan, 1)->startOfMonth()
            : Carbon::create($tahun, 1, 1)->startOfYear();

        $tanggalSelesai = $jenisPeriode === 'bulanan'
            ? $tanggalMulai->copy()->endOfMonth()
            : $tanggalMulai->copy()->endOfYear();

        $namaIndikator = strtolower(trim($indikator->nama_indikator));

        $nilai = match (true) {
            str_contains($namaIndikator, 'jumlah wisatawan') =>
                $this->jumlahWisatawan($tanggalMulai, $tanggalSelesai),

            str_contains($namaIndikator, 'jumlah pemesanan') =>
                $this->jumlahPemesanan($tanggalMulai, $tanggalSelesai),

            str_contains($namaIndikator, 'total pendapatan') =>
                $this->totalPendapatan($tanggalMulai, $tanggalSelesai),

            str_contains($namaIndikator, 'jumlah transaksi') =>
                $this->jumlahTransaksi($tanggalMulai, $tanggalSelesai),

            str_contains($namaIndikator, 'jumlah kerja sama dengan mitra lokal') =>
                $this->jumlahKerjaSamaMitra(
                    $tanggalMulai,
                    $tanggalSelesai
                ),

            default => throw ValidationException::withMessages([
                'data.id_indikator' =>
                    'Indikator "' . $indikator->nama_indikator .
                    '" belum memiliki rumus perhitungan otomatis.',
            ]),
        };

        return [
            'id_indikator' => $idIndikator,
            'jenis_periode' => $jenisPeriode,
            'bulan' => $jenisPeriode === 'bulanan' ? $bulan : null,
            'tahun' => $tahun,
            'nilai' => $nilai,
            'keterangan' => $this->buatKeterangan(
                $indikator->nama_indikator,
                $jenisPeriode,
                $bulan,
                $tahun
            ),
        ];
    }

    /**
     * Menghitung jumlah kerja sama baru berdasarkan periode_mulai.
     *
     * Bulanan:
     * Menghitung mitra yang mulai bekerja sama pada bulan tersebut.
     *
     * Tahunan:
     * Menghitung seluruh mitra yang mulai bekerja sama
     * selama Januari sampai Desember.
     */
    private function jumlahKerjaSamaMitra(
        Carbon $mulai,
        Carbon $selesai
    ): int {
        return (int) Mitra::query()
            ->whereBetween('periode_mulai', [
                $mulai->toDateString(),
                $selesai->toDateString(),
            ])
            ->count();
    }

    /**
     * Membuat atau memperbarui pengukuran SDGs mitra
     * berdasarkan tanggal mulai kerja sama.
     *
     * Pengukuran bulanan dan tahunan akan dibuat
     * apabila belum tersedia.
     */
    public function perbaruiPengukuranMitraUntukTanggal(
        CarbonInterface|string $tanggal
    ): void {
        $idIndikator = $this->cariIdIndikator(self::INDIKATOR_MITRA);

        if ($idIndikator === null) {
            return;
        }

        $tanggal = Carbon::parse($tanggal);

        $periode = [
            [
                'jenis_periode' => 'bulanan',
                'tahun' => (int) $tanggal->year,
                'bulan' => (int) $tanggal->month,
            ],
            [
                'jenis_periode' => 'tahunan',
                'tahun' => (int) $tanggal->year,
                'bulan' => null,
            ],
        ];

        foreach ($periode as $data) {
            $hasil = $this->hitung(
                $idIndikator,
                $data['jenis_periode'],
                $data['tahun'],
                $data['bulan']
            );

            $pengukuran = PengukuranSdg::query()
                ->where('id_indikator', $idIndikator)
                ->where('jenis_periode', $data['jenis_periode'])
                ->where('tahun', $data['tahun'])
                ->when(
                    $data['bulan'] === null,
                    fn ($query) => $query->whereNull('bulan'),
                    fn ($query) => $query->where('bulan', $data['bulan'])
                )
                ->first();

            if ($pengukuran) {
                $pengukuran->update([
                    'nilai' => $hasil['nilai'],
                    'keterangan' => $hasil['keterangan'],
                ]);
            } else {
                PengukuranSdg::create($hasil);
            }
        }
    }

    /**
     * Hanya memperbarui pengukuran yang sudah tersedia.
     * Tidak membuat pengukuran baru jika datanya tidak ditemukan.
     */
    public function simpanAtauPerbarui(
        int $idIndikator,
        string $jenisPeriode,
        int $tahun,
        ?int $bulan = null
    ): ?PengukuranSdg {
        $hasil = $this->hitung(
            $idIndikator,
            $jenisPeriode,
            $tahun,
            $bulan
        );

        $pengukuran = PengukuranSdg::query()
            ->where('id_indikator', $hasil['id_indikator'])
            ->where('jenis_periode', $hasil['jenis_periode'])
            ->where('tahun', $hasil['tahun'])
            ->when(
                $hasil['bulan'] === null,
                fn ($query) => $query->whereNull('bulan'),
                fn ($query) => $query->where('bulan', $hasil['bulan'])
            )
            ->first();

        if (!$pengukuran) {
            return null;
        }

        $pengukuran->update([
            'nilai' => $hasil['nilai'],
            'keterangan' => $hasil['keterangan'],
        ]);

        return $pengukuran;
    }

    /**
     * Memperbarui pengukuran bulanan dan tahunan
     * yang sudah tersedia berdasarkan tanggal sumber.
     */
    public function perbaruiIndikatorUntukTanggal(
        string $namaIndikator,
        CarbonInterface|string $tanggal
    ): void {
        $idIndikator = $this->cariIdIndikator($namaIndikator);

        if ($idIndikator === null) {
            return;
        }

        $tanggal = Carbon::parse($tanggal);

        $this->simpanAtauPerbarui(
            $idIndikator,
            'bulanan',
            (int) $tanggal->year,
            (int) $tanggal->month
        );

        $this->simpanAtauPerbarui(
            $idIndikator,
            'tahunan',
            (int) $tanggal->year,
            null
        );
    }

    /**
     * Menghitung jumlah wisatawan yang benar-benar berkunjung.
     */
    private function jumlahWisatawan($mulai, $selesai): int
    {
        return (int) Pemesanan::query()
            ->where('status_pemesanan', 'Selesai')
            ->where('status_kunjungan', 'Terlaksana')
            ->whereHas('jadwalKunjungan', function ($query) use ($mulai, $selesai) {
                $query->whereBetween('tanggal', [
                    $mulai->toDateString(),
                    $selesai->toDateString(),
                ]);
            })
            ->sum('jumlah_wisatawan');
    }

    /**
     * Menghitung jumlah pemesanan yang selesai.
     */
    private function jumlahPemesanan($mulai, $selesai): int
    {
        return (int) Pemesanan::query()
            ->where('status_pemesanan', 'Selesai')
            ->whereHas('jadwalKunjungan', function ($query) use ($mulai, $selesai) {
                $query->whereBetween('tanggal', [
                    $mulai->toDateString(),
                    $selesai->toDateString(),
                ]);
            })
            ->count();
    }

    /**
     * Menghitung total pendapatan dari pembayaran terverifikasi
     * berdasarkan tanggal jadwal kunjungan.
     */
    private function totalPendapatan($mulai, $selesai): float
    {
        return (float) Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($mulai, $selesai) {
                $query->whereBetween('tanggal', [
                    $mulai->toDateString(),
                    $selesai->toDateString(),
                ]);
            })
            ->sum('nominal');
    }

    /**
     * Menghitung jumlah transaksi pembayaran terverifikasi
     * berdasarkan tanggal pembayaran.
     */
    private function jumlahTransaksi($mulai, $selesai): int
    {
        return (int) Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereNotNull('tanggal_bayar')
            ->whereBetween('tanggal_bayar', [
                $mulai->copy()->startOfDay(),
                $selesai->copy()->endOfDay(),
            ])
            ->count();
    }

    /**
     * Membuat keterangan hasil pengukuran.
     */
    private function buatKeterangan(
        string $namaIndikator,
        string $jenisPeriode,
        ?int $bulan,
        int $tahun
    ): string {
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $periode = $jenisPeriode === 'bulanan'
            ? ($namaBulan[$bulan] ?? '-') . ' ' . $tahun
            : 'Tahun ' . $tahun;

        return 'Hasil pengukuran indikator ' . $namaIndikator .
            ' untuk periode ' . $periode .
            ', dihitung otomatis berdasarkan data sistem.';
    }
}
