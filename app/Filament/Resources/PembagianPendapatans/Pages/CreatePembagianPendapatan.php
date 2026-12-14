<?php

namespace App\Filament\Resources\PembagianPendapatans\Pages;

use App\Filament\Resources\PembagianPendapatans\PembagianPendapatanResource;
use App\Models\DetailPembagianPendapatan;
use App\Models\DetailPaketWisata;
use App\Models\Pembayaran;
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
                'pemesanan.layananTambahan.layanan.pihakPenerimas',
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

        $layananPaket = DetailPaketWisata::query()
            ->where('id_paket_wisata', $pemesanan->id_paket)
            ->with('layanan.pihakPenerimas')
            ->get();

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

        $layananTambahanTersedia = $pemesanan->layananTambahan
            ->keyBy(fn ($tambahan) => (string) $tambahan->id_layanan_tambahan);

        $layananPaketInput = $group['layanan'] ?? [];
        $layananTambahanInput = $group['layananTambahan'] ?? [];

        // Dicocokkan per pasangan layanan dan pihak penerima,
        // karena satu layanan bisa memiliki beberapa penerima.
        $idLayananPaketTersedia = $layananPaketTersedia
            ->flatMap(fn ($layanan) => $layanan->pihakPenerimas->map(
                fn ($pihak) => $layanan->id_layanan . '-' . $pihak->id_pihak_penerima
            ))
            ->sort()
            ->values()
            ->all();

        $idLayananPaketInput = collect($layananPaketInput)
            ->map(fn ($row) => ($row['id_layanan'] ?? '') . '-' . ($row['id_pihak_penerima'] ?? ''))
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

        $idTambahanTersedia = $layananTambahanTersedia
            ->flatMap(fn ($tambahan) => ($tambahan->layanan?->pihakPenerimas ?? collect())->map(
                fn ($pihak) => $tambahan->id_layanan_tambahan . '-' . $pihak->id_pihak_penerima
            ))
            ->sort()
            ->values()
            ->all();

        $idTambahanInput = collect($layananTambahanInput)
            ->map(fn ($row) => ($row['id_layanan_tambahan'] ?? '') . '-' . ($row['id_pihak_penerima'] ?? ''))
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

        $totalDibayar = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');

        $totalPembayaran = (int) round($totalDibayar * 100);
        $totalPembagian = 0;
        $rincianUntukDisimpan = [];

        foreach ($layananPaketInput as $row) {
            $idLayanan = (string) ($row['id_layanan'] ?? '');

            $layanan = $layananPaketTersedia->get($idLayanan);

            if (! $layanan) {
                throw ValidationException::withMessages([
                    'data.kelompokPemesanan' => 'Data layanan paket tidak ditemukan.',
                ]);
            }

            $rincianUntukDisimpan[] = $this->validasiPenerima(
                $row,
                $layanan,
                $idPemesanan,
                false,
                $totalPembagian
            );
        }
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

            $rincianUntukDisimpan[] = $this->validasiPenerima(
                $row,
                $layanan,
                $idPemesanan,
                true,
                $totalPembagian
            );
        }
        if ($totalPembagian > $totalPembayaran) {
            $formatPembagian = number_format($totalPembagian / 100, 0, ',', '.');
            $formatPembayaran = number_format($totalPembayaran / 100, 0, ',', '.');

            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Total alokasi Rp{$formatPembagian} melebihi total pendapatan Rp{$formatPembayaran}. Kurangi nominal pembagian terlebih dahulu.",
            ]);
        }

        $this->rincianUntukDisimpan = $rincianUntukDisimpan;

        $data['id_user'] = auth()->id();
        $data['periode'] = $periode;
        $data['total_pendapatan'] = $totalPembayaran / 100;

        unset(
            $data['bulan'],
            $data['tahun'],
            $data['id_pembayaran'],
            $data['kelompokPemesanan']
        );

        return $data;
    }

    private function validasiPenerima(
        array $row,
        $layanan,
        int $idPemesanan,
        bool $layananTambahan,
        int &$totalPembagian
    ): array {
        if ($layanan->pihakPenerimas->isEmpty()) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Layanan {$layanan->nama_layanan} belum memiliki pihak penerima.",
            ]);
        }

        $pihak = $layanan->pihakPenerimas
            ->firstWhere('id_pihak_penerima', (int) ($row['id_pihak_penerima'] ?? 0));

        if (! $pihak) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Pihak penerima layanan {$layanan->nama_layanan} tidak sesuai.",
            ]);
        }

        $nominalAngka = (int) preg_replace(
            '/\D/',
            '',
            (string) ($row['nominal_bagian'] ?? '')
        );

        if ($nominalAngka <= 0) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => "Nominal pembagian untuk {$layanan->nama_layanan} wajib diisi dan harus lebih dari nol.",
            ]);
        }

        $nominalSen = $nominalAngka * 100;
        $totalPembagian += $nominalSen;

        $namaLayanan = $layanan->nama_layanan;

        if ($layananTambahan) {
            $namaLayanan .= ' (Tambahan)';
        }

        return [
            'id_pemesanan' => $idPemesanan,
            'id_layanan' => $layanan->id_layanan,
            'id_pihak_penerima' => $pihak->id_pihak_penerima,
            'nama_layanan' => $namaLayanan,
            'nama_pihak_penerima' => $pihak->nama_pihak,
            'nominal_bagian' => $nominalAngka,
        ];
    }

    protected function afterCreate(): void
    {
        DB::transaction(function () {
            foreach ($this->rincianUntukDisimpan as $row) {
                $this->record->detailPembagianPendapatan()->create([
                    'id_pemesanan' => $row['id_pemesanan'],
                    'id_layanan' => $row['id_layanan'],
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
