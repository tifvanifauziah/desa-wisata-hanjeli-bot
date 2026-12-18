<?php

namespace App\Filament\Resources\PembagianPendapatans\Pages;

use App\Filament\Resources\PembagianPendapatans\PembagianPendapatanResource;
use App\Models\DetailPembagianPendapatan;
use App\Models\Pembayaran;
use App\Models\PihakPenerima;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreatePembagianPendapatan extends CreateRecord
{
    protected static string $resource = PembagianPendapatanResource::class;

    protected array $rincianUntukDisimpan = [];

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
                'data.id_pembayaran' => 'Pilih satu pembayaran dan isi rincian pembagian terlebih dahulu.',
            ]);
        }

        if (count($kelompok) !== 1) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Satu laporan hanya boleh memiliki satu pemesanan.',
            ]);
        }

        $periode = $tahun . '-' . $bulan;

        $pembayaran = Pembayaran::query()
            ->where('id_pembayaran', $idPembayaran)
            ->whereIn(
                'id_pembayaran',
                Pembayaran::query()
                    ->selectRaw('MAX(id_pembayaran)')
                    ->groupBy('id_pemesanan')
            )
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->with([
                'pemesanan',
                'pemesanan.pembayarans',
                'pemesanan.layananTambahan.layanan',
            ])
            ->first();

        if (! $pembayaran || ! $pembayaran->pemesanan) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' => 'Pembayaran tidak valid, belum terverifikasi, atau tidak sesuai periode.',
            ]);
        }

        $pemesanan = $pembayaran->pemesanan;
        $idPemesanan = (int) $pemesanan->id_pemesanan;

        $sudahDibagikan = DetailPembagianPendapatan::query()
            ->where('id_pemesanan', $idPemesanan)
            ->exists();

        if ($sudahDibagikan) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' => 'Pemesanan ini sudah pernah digunakan dalam pembagian pendapatan.',
            ]);
        }

        $group = array_values($kelompok)[0];

        if ((string) ($group['id_pemesanan'] ?? '') !== (string) $idPemesanan) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Data pemesanan tidak sesuai dengan pembayaran yang dipilih.',
            ]);
        }

        // Ambil layanan yang termasuk dalam paket wisata.
        // Gunakan relasi yang sama dengan Form agar sumber daftar layanan konsisten.
        $layananPaket = $pemesanan->paketWisata
            ?->detailPaketWisata()
            ->with('layanan')
            ->get() ?? collect();

        if ($layananPaket->isEmpty()) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Paket wisata ini belum memiliki layanan.',
            ]);
        }

        $layananPaketTersedia = collect();

        foreach ($layananPaket as $detail) {
            if ($detail->layanan) {
                $layananPaketTersedia->put(
                    (string) $detail->layanan->id_layanan,
                    $detail->layanan
                );
            }
        }

        // Ambil layanan tambahan berdasarkan pemesanan.
        $layananTambahanTersedia = $pemesanan->layananTambahan
            ->keyBy(fn ($tambahan) => (string) $tambahan->id_layanan_tambahan);

        $layananPaketInput = $group['layanan'] ?? [];
        $layananTambahanInput = $group['layananTambahan'] ?? [];

        // Pastikan semua layanan paket dimasukkan tepat satu kali.
        $idLayananPaketTersedia = $layananPaketTersedia
            ->keys()
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        $idLayananPaketInput = collect($layananPaketInput)
            ->pluck('id_layanan')
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        if (
            $idLayananPaketTersedia !== $idLayananPaketInput ||
            count($idLayananPaketInput) !== count(array_unique($idLayananPaketInput))
        ) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Daftar layanan paket tidak sesuai dengan paket wisata.',
            ]);
        }

        // Pastikan semua layanan tambahan dimasukkan tepat satu kali.
        $idTambahanTersedia = $layananTambahanTersedia
            ->keys()
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        $idTambahanInput = collect($layananTambahanInput)
            ->pluck('id_layanan_tambahan')
            ->map(fn ($id) => (string) $id)
            ->sort()
            ->values()
            ->all();

        if (
            $idTambahanTersedia !== $idTambahanInput ||
            count($idTambahanInput) !== count(array_unique($idTambahanInput))
        ) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Daftar layanan tambahan tidak sesuai dengan pemesanan.',
            ]);
        }

        // Hitung total pembayaran yang sudah terverifikasi.
        $totalDibayar = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');

        // Menggunakan satuan rupiah tanpa desimal.
        $totalPembayaran = (int) round($totalDibayar);
        $totalPembagian = 0;
        $rincianUntukDisimpan = [];

        // Validasi dan kumpulkan pembagian layanan paket.
        foreach ($layananPaketInput as $row) {
            $idLayanan = (string) ($row['id_layanan'] ?? '');

            $layanan = $layananPaketTersedia->get($idLayanan);

            if (! $layanan) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => 'Data layanan paket tidak ditemukan.',
                ]);
            }

            $penerimaInput = $row['penerima'] ?? [];

            $this->validasiDaftarPenerima(
                $penerimaInput,
                $layanan,
                $idPemesanan,
                null,
                false,
                $totalPembagian,
                $rincianUntukDisimpan
            );
        }

        // Validasi dan kumpulkan pembagian layanan tambahan.
        foreach ($layananTambahanInput as $row) {
            $idTambahan = (string) ($row['id_layanan_tambahan'] ?? '');

            $tambahan = $layananTambahanTersedia->get($idTambahan);
            $layanan = $tambahan?->layanan;

            if (! $tambahan || ! $layanan) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => 'Data layanan tambahan tidak ditemukan.',
                ]);
            }

            if ((string) ($row['id_layanan'] ?? '') !== (string) $layanan->id_layanan) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => 'Data layanan tambahan tidak sesuai dengan pemesanan.',
                ]);
            }

            $penerimaInput = $row['penerima'] ?? [];

            $this->validasiDaftarPenerima(
                $penerimaInput,
                $layanan,
                $idPemesanan,
                (int) $tambahan->id_layanan_tambahan,
                true,
                $totalPembagian,
                $rincianUntukDisimpan
            );
        }

        // Pastikan total pembagian tidak melebihi pendapatan.
        if ($totalPembagian > $totalPembayaran) {
            $formatPembagian = number_format($totalPembagian, 0, ',', '.');
            $formatPembayaran = number_format($totalPembayaran, 0, ',', '.');

            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Total alokasi Rp{$formatPembagian} melebihi total pendapatan Rp{$formatPembayaran}. Kurangi nominal pembagian terlebih dahulu.",
            ]);
        }

        $this->rincianUntukDisimpan = $rincianUntukDisimpan;

        $data['id_user'] = auth()->id();
        $data['periode'] = $periode;
        $data['total_pendapatan'] = $totalPembayaran;

        unset(
            $data['bulan'],
            $data['tahun'],
            $data['id_pembayaran'],
            $data['kelompokPemesanan']
        );

        return $data;
    }

    /**
     * Validasi daftar penerima untuk satu layanan.
     * Satu layanan dapat memiliki beberapa pihak penerima.
     */
    private function validasiDaftarPenerima(
        array $penerimaInput,
        $layanan,
        int $idPemesanan,
        ?int $idLayananTambahan,
        bool $layananTambahan,
        int &$totalPembagian,
        array &$rincianUntukDisimpan
    ): void {
        if (empty($penerimaInput)) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Pilih minimal satu pihak penerima untuk layanan {$layanan->nama_layanan}.",
            ]);
        }

        $idPenerimaTerpilih = [];

        foreach ($penerimaInput as $penerimaRow) {
            $idPihak = (int) ($penerimaRow['id_pihak_penerima'] ?? 0);

            if (! $idPihak) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => "Pihak penerima untuk layanan {$layanan->nama_layanan} wajib dipilih.",
                ]);
            }

            // Cegah penerima yang sama dipilih dua kali pada layanan yang sama.
            if (in_array($idPihak, $idPenerimaTerpilih, true)) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => "Pihak penerima yang sama tidak boleh dipilih lebih dari satu kali pada layanan {$layanan->nama_layanan}.",
                ]);
            }

            $idPenerimaTerpilih[] = $idPihak;

            $pihak = PihakPenerima::query()
                ->find($idPihak);

            if (! $pihak) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => 'Pihak penerima yang dipilih tidak ditemukan.',
                ]);
            }

            $nominalAngka = (int) preg_replace(
                '/\D/',
                '',
                (string) ($penerimaRow['nominal_bagian'] ?? '')
            );

            if ($nominalAngka <= 0) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => "Nominal pembagian untuk {$pihak->nama_pihak} pada layanan {$layanan->nama_layanan} wajib diisi dan harus lebih dari nol.",
                ]);
            }

            $totalPembagian += $nominalAngka;

            $namaLayanan = $layanan->nama_layanan;

            if ($layananTambahan) {
                $namaLayanan .= ' (Tambahan)';
            }

            $rincianUntukDisimpan[] = [
                'id_pemesanan' => $idPemesanan,
                'id_layanan' => $layanan->id_layanan,
                'id_layanan_tambahan' => $idLayananTambahan,
                'id_pihak_penerima' => $pihak->id_pihak_penerima,
                'nama_layanan' => $namaLayanan,
                'nama_pihak_penerima' => $pihak->nama_pihak,
                'nominal_bagian' => $nominalAngka,
            ];
        }
    }

    protected function afterCreate(): void
    {
        DB::transaction(function () {
            foreach ($this->rincianUntukDisimpan as $row) {
                $this->record->detailPembagianPendapatan()->create([
                    'id_pemesanan' => $row['id_pemesanan'],
                    'id_layanan' => $row['id_layanan'],
                    'id_layanan_tambahan' => $row['id_layanan_tambahan'],
                    'id_pihak_penerima' => $row['id_pihak_penerima'],
                    'nama_layanan' => $row['nama_layanan'],
                    'nama_pihak_penerima' => $row['nama_pihak_penerima'],
                    'nominal_bagian' => $row['nominal_bagian'],
                ]);
            }
        });

        Notification::make()
            ->success()
            ->title('Pembagian pendapatan berhasil disimpan')
            ->body('Pembagian pendapatan paket dan layanan tambahan berhasil disimpan.')
            ->send();
    }
}
