<?php

namespace App\Filament\Resources\PembagianPendapatans\Pages;

use App\Filament\Resources\PembagianPendapatans\PembagianPendapatanResource;
use App\Models\PembagianPendapatan;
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

        if (! $bulan || ! $tahun || ! $idPembayaran) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' => 'Bulan, tahun, dan pembayaran wajib dipilih.',
            ]);
        }

        if (count($kelompok) !== 1) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' => 'Informasi pemesanan tidak valid.',
            ]);
        }

        $periode = $tahun . '-' . str_pad(
            (string) $bulan,
            2,
            '0',
            STR_PAD_LEFT
        );

        /*
         * Pastikan pembayaran belum pernah dibagikan.
         */
        $sudahDibagikan = PembagianPendapatan::query()
            ->whereNotNull('id_pembayaran')
            ->select('id_pembayaran');

        /*
         * Ambil pembayaran berdasarkan ID secara langsung.
         *
         * Tidak menggunakan filter pembayaran terakhir
         * berdasarkan id_pemesanan.
         */
        $pembayaran = Pembayaran::query()
            ->where('id_pembayaran', $idPembayaran)
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereNotIn('id_pembayaran', $sudahDibagikan)
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->with([
                'pemesanan.pembayarans',
            ])
            ->first();

        if (! $pembayaran || ! $pembayaran->pemesanan) {
            throw ValidationException::withMessages([
                'data.id_pembayaran' =>
                    'Pembayaran tidak valid, belum terverifikasi, atau sudah pernah dibagikan.',
            ]);
        }

        $pemesanan = $pembayaran->pemesanan;

        $group = array_values($kelompok)[0];

        if (
            (string) ($group['id_pemesanan'] ?? '') !==
            (string) $pemesanan->id_pemesanan
        ) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' =>
                    'Data pemesanan tidak sesuai dengan pembayaran.',
            ]);
        }

        $rincianUntukDisimpan = [];
        $totalPembagian = 0;

        /*
         * Proses layanan paket dan layanan tambahan.
         */
        foreach ([
            'layanan',
            'layananTambahan',
        ] as $jenis) {

            foreach (($group[$jenis] ?? []) as $layanan) {

                $namaLayanan = trim(
                    (string) ($layanan['nama_layanan'] ?? '')
                );

                if ($namaLayanan === '') {
                    continue;
                }

                $penerimaInput = $layanan['penerima'] ?? [];

                if (empty($penerimaInput)) {
                    throw ValidationException::withMessages([
                        'data.kelompokPemesanan' =>
                            "Tambahkan pihak penerima untuk layanan {$namaLayanan}.",
                    ]);
                }

                $idPenerimaPadaLayanan = [];

                foreach ($penerimaInput as $row) {

                    $idPihak = (int) ($row['id_pihak_penerima'] ?? 0);

                    if (! $idPihak) {
                        throw ValidationException::withMessages([
                            'data.kelompokPemesanan' =>
                                "Pilih pihak penerima untuk layanan {$namaLayanan}.",
                        ]);
                    }

                    /*
                     * Penerima yang sama tidak boleh
                     * dipilih dua kali dalam satu layanan.
                     */
                    if (in_array($idPihak, $idPenerimaPadaLayanan, true)) {
                        throw ValidationException::withMessages([
                            'data.kelompokPemesanan' =>
                                "Pihak penerima yang sama tidak boleh dipilih dua kali pada layanan {$namaLayanan}.",
                        ]);
                    }

                    $idPenerimaPadaLayanan[] = $idPihak;

                    $pihak = PihakPenerima::query()->find($idPihak);

                    if (! $pihak) {
                        throw ValidationException::withMessages([
                            'data.kelompokPemesanan' =>
                                'Pihak penerima yang dipilih tidak ditemukan.',
                        ]);
                    }

                    /*
                     * Bersihkan format nominal.
                     * Contoh: 800.000 menjadi 800000.
                     */
                    $nominalInput = $row['nominal_bagian'] ?? null;

                    $nominal = (float) preg_replace(
                        '/\D/',
                        '',
                        (string) $nominalInput
                    );

                    if ($nominal <= 0) {
                        throw ValidationException::withMessages([
                            'data.kelompokPemesanan' =>
                                "Nominal pembagian untuk {$pihak->nama_pihak} pada layanan {$namaLayanan} wajib diisi dan harus lebih dari nol.",
                        ]);
                    }

                    $totalPembagian += $nominal;

                    $rincianUntukDisimpan[] = [
                        'nama_layanan' => $namaLayanan,
                        'id_pihak_penerima' => $pihak->id_pihak_penerima,
                        'nominal_bagian' => $nominal,
                    ];
                }
            }
        }

        if (empty($rincianUntukDisimpan)) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' =>
                    'Isi minimal satu pembagian pihak penerima.',
            ]);
        }

        /*
         * Hitung seluruh pembayaran terverifikasi
         * pada pemesanan tersebut.
         */
        $totalPendapatan = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');

        /*
         * Total alokasi tidak boleh melebihi pendapatan.
         */
        if ($totalPembagian > $totalPendapatan) {
            throw ValidationException::withMessages([
                'data.kelompokPemesanan' =>
                    'Total alokasi Rp' .
                    number_format($totalPembagian, 0, ',', '.') .
                    ' melebihi total pendapatan Rp' .
                    number_format($totalPendapatan, 0, ',', '.') .
                    '. Kurangi nominal pembagian terlebih dahulu.',
            ]);
        }

        $this->rincianUntukDisimpan = $rincianUntukDisimpan;

        $data['id_user'] = auth()->id();
        $data['id_pembayaran'] = $pembayaran->id_pembayaran;
        $data['periode'] = $periode;
        $data['total_pendapatan'] = $totalPendapatan;

        unset(
            $data['bulan'],
            $data['tahun'],
            $data['kelompokPemesanan']
        );

        return $data;
    }

    protected function afterCreate(): void
    {
        DB::transaction(function (): void {

            foreach ($this->rincianUntukDisimpan as $row) {

                $this->record->detailPembagianPendapatan()->create([
                    'nama_layanan' => $row['nama_layanan'],
                    'id_pihak_penerima' => $row['id_pihak_penerima'],
                    'nominal_bagian' => $row['nominal_bagian'],
                ]);
            }

        });

        Notification::make()
            ->success()
            ->title('Pembagian pendapatan berhasil disimpan')
            ->body('Rincian layanan dan pihak penerima berhasil disimpan.')
            ->send();
    }
}
