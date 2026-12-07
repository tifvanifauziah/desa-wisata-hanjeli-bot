<?php

namespace App\Filament\Resources\PembagianPendapatans\Pages;

use App\Filament\Resources\PembagianPendapatans\PembagianPendapatanResource;
use App\Models\PembagianPendapatan;
use App\Models\DetailPembagianPendapatan;
use App\Models\DetailPaketWisata;
use App\Models\Pembayaran;
use App\Models\Layanan;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class CreatePembagianPendapatan extends CreateRecord
{
    protected static string $resource = PembagianPendapatanResource::class;

    /**
     * Menyimpan sementara rincian kelompok pemesanan
     * sebelum data laporan dibuat.
     */
    protected array $kelompokUntukDisimpan = [];

    /**
     * Validasi dan persiapan data sebelum laporan dibuat.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $bulan = $data['bulan'] ?? null;
        $tahun = $data['tahun'] ?? null;

        $idPembayaran = $data['id_pembayaran'] ?? null;
        $kelompok = $data['kelompokPemesanan'] ?? [];

        if (! $bulan || ! $tahun) {
            throw ValidationException::withMessages([
                'data.bulan' => 'Bulan dan tahun wajib dipilih.',
            ]);
        }

        if (! $idPembayaran || empty($kelompok)) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' =>
                    'Pilih satu pembayaran dan isi rincian pembagian terlebih dahulu.',
            ]);
        }

        $periode = $tahun . '-' . $bulan;

        // Ambil pembayaran yang dipilih.
        $pembayaran = Pembayaran::query()
            ->where('id_pembayaran', $idPembayaran)
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->with('pemesanan')
            ->first();

        if (! $pembayaran) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' =>
                    'Pembayaran tidak valid, belum terverifikasi, atau tidak sesuai periode.',
            ]);
        }

        // Pastikan pembayaran belum pernah dibagikan.
        $sudahDibagikan = DetailPembagianPendapatan::query()
            ->where('id_pemesanan', $pembayaran->id_pemesanan)
            ->exists();

        if ($sudahDibagikan) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' =>
                    'Pembayaran ini sudah pernah digunakan dalam pembagian pendapatan.',
            ]);
        }

        $idPemesananDiproses = [];

        $totalPembayaran = (int) round(
            (float) $pembayaran->nominal * 100
        );

        foreach ($kelompok as $group) {

            $idPemesanan = $group['id_pemesanan'] ?? null;

            if (! $idPemesanan) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        'ID pemesanan tidak ditemukan.',
                ]);
            }

            // Pastikan hanya pemesanan milik pembayaran terpilih.
            if (
                (string) $idPemesanan !==
                (string) $pembayaran->id_pemesanan
            ) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        'Pemesanan tidak sesuai dengan ID pembayaran yang dipilih.',
                ]);
            }

            // Pastikan pemesanan tidak muncul dua kali.
            if (in_array($idPemesanan, $idPemesananDiproses)) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        "Pemesanan {$idPemesanan} tercatat lebih dari satu kali.",
                ]);
            }

            $idPemesananDiproses[] = $idPemesanan;

            $idPaket = $pembayaran->pemesanan->id_paket;

            // Ambil seluruh layanan dari paket wisata.
            $layananPaket = DetailPaketWisata::query()
                ->where('id_paket_wisata', $idPaket)
                ->with('layanan.pihakPenerima')
                ->get();

            $layananInput = $group['layanan'] ?? [];

            if ($layananPaket->isEmpty() || empty($layananInput)) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        "Rincian layanan pemesanan {$idPemesanan} belum tersedia.",
                ]);
            }

            // Pastikan semua layanan paket masuk tepat satu kali.
            $idLayananPaket = $layananPaket
                ->pluck('id_layanan')
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            $idLayananInput = collect($layananInput)
                ->pluck('id_layanan')
                ->map(fn ($id) => (string) $id)
                ->sort()
                ->values()
                ->all();

            if (
                $idLayananPaket !== $idLayananInput ||
                count($idLayananInput) !== count(array_unique($idLayananInput))
            ) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        "Daftar layanan pemesanan {$idPemesanan} tidak sesuai dengan paket wisata.",
                ]);
            }

            $totalPembagian = 0;

            foreach ($layananInput as $row) {

                $idLayanan = $row['id_layanan'] ?? null;

                $detailPaket = $layananPaket->first(
                    fn ($item) =>
                        (string) $item->id_layanan === (string) $idLayanan
                );

                if (
                    ! $detailPaket ||
                    ! $detailPaket->layanan ||
                    ! $detailPaket->layanan->pihakPenerima
                ) {
                    throw ValidationException::withMessages([
                        'data.kelompokPemesanan' =>
                            "Data layanan atau pihak penerima pada pemesanan {$idPemesanan} tidak valid.",
                    ]);
                }

                // Pastikan pihak penerima sesuai dengan data layanan.
                if (
                    (string) ($row['id_pihak_penerima'] ?? '') !==
                    (string) $detailPaket->layanan->id_pihak_penerima
                ) {
                    throw ValidationException::withMessages([
                        'data.kelompokPemesanan' =>
                            "Pihak penerima layanan pada pemesanan {$idPemesanan} tidak sesuai.",
                    ]);
                }

                // Nominal pembagian wajib diisi dan lebih dari nol.
                if (
                    ! isset($row['nominal_bagian']) ||
                    ! is_numeric($row['nominal_bagian']) ||
                    (float) $row['nominal_bagian'] <= 0
                ) {
                    throw ValidationException::withMessages([
                        'data.kelompokPemesanan' =>
                            "Nominal pembagian pada pemesanan {$idPemesanan} wajib diisi dan harus lebih dari nol.",
                    ]);
                }

                // Gunakan satuan sen agar perbandingan akurat.
                $totalPembagian += (int) round(
                    (float) $row['nominal_bagian'] * 100
                );
            }

            // Total alokasi tidak boleh melebihi pendapatan.
            if ($totalPembagian > $totalPembayaran) {

                $formatPembagian = number_format(
                    $totalPembagian / 100,
                    0,
                    ',',
                    '.'
                );

                $formatPembayaran = number_format(
                    $totalPembayaran / 100,
                    0,
                    ',',
                    '.'
                );

                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' =>
                        "Total alokasi Rp{$formatPembagian} melebihi total pendapatan Rp{$formatPembayaran}. Kurangi nominal pembagian terlebih dahulu.",
                ]);
            }
        }

        // Pastikan hanya ada satu kelompok pemesanan.
        if (
            count($idPemesananDiproses) !== 1 ||
            (string) $idPemesananDiproses[0] !==
            (string) $pembayaran->id_pemesanan
        ) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' =>
                    'Satu laporan hanya boleh memiliki satu pemesanan dari satu pembayaran.',
            ]);
        }

        // Simpan sementara rincian layanan.
        $this->kelompokUntukDisimpan = $kelompok;

        // Isi data laporan utama.
        $data['id_user'] = auth()->id();
        $data['periode'] = $periode;
        $data['total_pendapatan'] = $totalPembayaran / 100;

        // Hapus field yang bukan kolom tabel laporan utama.
        unset(
            $data['bulan'],
            $data['tahun'],
            $data['id_pembayaran'],
            $data['kelompokPemesanan']
        );

        return $data;
    }

    /**
     * Simpan seluruh rincian layanan setelah laporan dibuat.
     */
    protected function afterCreate(): void
    {
        DB::transaction(function () {
            foreach ($this->kelompokUntukDisimpan as $group) {

                $idPemesanan = $group['id_pemesanan'];

                foreach ($group['layanan'] as $row) {

                    $layanan = Layanan::find(
                        $row['id_layanan']
                    );

                    $pihak = $layanan?->pihakPenerima;

                    $this->record->detailPembagianPendapatan()->create([
                        'id_pemesanan' => $idPemesanan,
                        'id_layanan' => $row['id_layanan'],
                        'id_pihak_penerima' => $row['id_pihak_penerima'],
                        'nama_layanan' => $layanan?->nama_layanan,
                        'nama_pihak_penerima' => $pihak?->nama_pihak,
                        'nominal_bagian' => $row['nominal_bagian'],
                    ]);
                }
            }
        });

        Notification::make()
            ->success()
            ->title('Pembagian pendapatan berhasil disimpan')
            ->body('Data pembagian pendapatan dan seluruh rincian layanan berhasil dibuat.')
            ->send();
    }
}
