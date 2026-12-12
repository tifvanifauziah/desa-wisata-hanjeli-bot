<?php

namespace App\Filament\Resources\Pemesanans\Pages;

use App\Filament\Resources\Pemesanans\PemesananResource;
use App\Models\JadwalKunjungan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\PaketWisata;
use App\Models\Wisatawan;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreatePemesanan extends CreateRecord
{
    protected static string $resource = PemesananResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {

            /*
            |--------------------------------------------------------------------------
            | 1. VALIDASI ADMIN
            |--------------------------------------------------------------------------
            */

            $admin = Auth::user();

            if (! $admin) {
                throw ValidationException::withMessages([
                    'id_wisatawan' => 'Admin harus login terlebih dahulu.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 2. DATA WISATAWAN
            |--------------------------------------------------------------------------
            */

            if ($data['wisatawan_baru'] ?? false) {

                $nomorTelepon = $data['no_telp_wisatawan_baru'];

                // Gunakan wisatawan lama jika nomor telepon sudah terdaftar.
                $wisatawan = Wisatawan::where('no_telp', $nomorTelepon)
                    ->first();

                if (! $wisatawan) {
                    $wisatawan = Wisatawan::create([
                        'nama' => $data['nama_wisatawan_baru'],
                        'no_telp' => $nomorTelepon,
                    ]);
                }

            } else {

                $wisatawan = Wisatawan::find(
                    $data['id_wisatawan'] ?? null
                );

                if (! $wisatawan) {
                    throw ValidationException::withMessages([
                        'id_wisatawan' => 'Data wisatawan tidak ditemukan.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 3. DATA PAKET WISATA
            |--------------------------------------------------------------------------
            */

            $paket = PaketWisata::find($data['id_paket'] ?? null);

            if (! $paket) {
                throw ValidationException::withMessages([
                    'id_paket' => 'Paket wisata tidak ditemukan.',
                ]);
            }

            $jumlahWisatawan = (int) ($data['jumlah_wisatawan'] ?? 0);

            if ($jumlahWisatawan < 1) {
                throw ValidationException::withMessages([
                    'jumlah_wisatawan' => 'Jumlah wisatawan minimal 1 orang.',
                ]);
            }

            $totalPaket = (float) $paket->harga * $jumlahWisatawan;

            /*
            |--------------------------------------------------------------------------
            | 4. TANGGAL KUNJUNGAN SESUAI DURASI PAKET
            |--------------------------------------------------------------------------
            */

            if (empty($data['tanggal_mulai'])) {
                throw ValidationException::withMessages([
                    'tanggal_mulai' => 'Tanggal mulai kunjungan wajib dipilih.',
                ]);
            }

            $tanggalMulai = Carbon::parse($data['tanggal_mulai'])
                ->startOfDay();

            $durasi = max(1, (int) $paket->durasi);

            $tanggalKunjungan = [];

            for ($i = 0; $i < $durasi; $i++) {
                $tanggalKunjungan[] = $tanggalMulai
                    ->copy()
                    ->addDays($i)
                    ->toDateString();
            }

            /*
            |--------------------------------------------------------------------------
            | 5. AMBIL DAN KUNCI JADWAL
            |--------------------------------------------------------------------------
            */

            $jadwals = JadwalKunjungan::query()
                ->whereIn('tanggal', $tanggalKunjungan)
                ->orderBy('tanggal')
                ->lockForUpdate()
                ->get()
                ->keyBy(fn ($jadwal) => $jadwal->tanggal->toDateString());

            if ($jadwals->count() !== count($tanggalKunjungan)) {
                throw ValidationException::withMessages([
                    'tanggal_mulai' =>
                        'Jadwal untuk salah satu tanggal kunjungan belum tersedia.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 6. VALIDASI STATUS DAN KUOTA SEMUA TANGGAL
            |--------------------------------------------------------------------------
            */

            foreach ($tanggalKunjungan as $tanggal) {

                $jadwal = $jadwals->get($tanggal);

                if ($jadwal->status_jadwal === 'Ditutup') {
                    throw ValidationException::withMessages([
                        'tanggal_mulai' =>
                            'Jadwal tanggal ' .
                            Carbon::parse($tanggal)->translatedFormat('d F Y') .
                            ' sedang ditutup.',
                    ]);
                }

                /*
                 * Menghitung pemesanan lama melalui id_jadwal
                 * dan pemesanan multi-hari melalui tabel pivot.
                 */
                $jumlahTerpesan = Pemesanan::query()
                    ->where('status_pemesanan', '!=', 'Dibatalkan')
                    ->where(function ($query) use ($jadwal) {

                        $query->where(
                            'id_jadwal',
                            $jadwal->id_jadwal
                        );

                        $query->orWhereHas('jadwals', function ($subQuery) use ($jadwal) {
                            $subQuery->where(
                                'jadwal_kunjungan.id_jadwal',
                                $jadwal->id_jadwal
                            );
                        });
                    })
                    ->sum('jumlah_wisatawan');

                $sisaKuota = (int) $jadwal->kuota - (int) $jumlahTerpesan;

                if ($sisaKuota < $jumlahWisatawan) {
                    throw ValidationException::withMessages([
                        'tanggal_mulai' =>
                            'Kuota tanggal ' .
                            Carbon::parse($tanggal)->translatedFormat('d F Y') .
                            " tidak mencukupi. Sisa kuota: {$sisaKuota} orang.",
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 7. SIMPAN PEMESANAN
            |--------------------------------------------------------------------------
            */

            $pemesanan = Pemesanan::create([
                'id_wisatawan' => $wisatawan->id_wisatawan,
                'nama_rombongan' => $data['nama_rombongan'] ?? null,
                'id_jadwal' => $jadwals->first()->id_jadwal,
                'id_paket' => $paket->id_paket,
                'tanggal_pesan' => $data['tanggal_pesan'],
                'jumlah_wisatawan' => $jumlahWisatawan,
                'total_biaya' => $totalPaket,
                'status_pemesanan' =>
                    $data['status_pemesanan'] ?? 'Menunggu Pembayaran',
            ]);

            /*
            |--------------------------------------------------------------------------
            | 8. HUBUNGKAN SEMUA TANGGAL KE PEMESANAN
            |--------------------------------------------------------------------------
            */

            $pemesanan->jadwals()->attach(
                $jadwals->pluck('id_jadwal')->all()
            );

            /*
            |--------------------------------------------------------------------------
            | 9. SIMPAN LAYANAN TAMBAHAN
            |--------------------------------------------------------------------------
            */

            $totalLayanan = 0;

            $daftarLayanan = $data['layanan'] ?? [];

            $layananTerpilih = [];

            foreach ($daftarLayanan as $item) {

                $idLayanan = $item['id_layanan'] ?? null;

                if (! $idLayanan) {
                    continue;
                }

                // Cegah layanan yang sama dipilih dua kali.
                if (in_array($idLayanan, $layananTerpilih)) {
                    throw ValidationException::withMessages([
                        'layanan' =>
                            'Layanan yang sama tidak boleh dipilih lebih dari satu kali.',
                    ]);
                }

                $layananTerpilih[] = $idLayanan;

                $layanan = Layanan::with('satuanHarga')
                    ->find($idLayanan);

                if (! $layanan) {
                    throw ValidationException::withMessages([
                        'layanan' => 'Data layanan tidak ditemukan.',
                    ]);
                }

                $namaSatuan = strtolower(
                    trim($layanan->satuanHarga?->nama_satuan ?? '')
                );

                /*
                 * Per Rombongan:
                 * Selalu dihitung satu kali.
                 *
                 * Per Orang, Per Jam, Per Unit, dan satuan lainnya:
                 * Menggunakan jumlah yang diisi admin.
                 */
                if (str_contains($namaSatuan, 'rombongan')) {
                    $jumlah = 1;
                } else {
                    $jumlah = (int) ($item['jumlah'] ?? 0);

                    if ($jumlah < 1) {
                        throw ValidationException::withMessages([
                            'layanan' =>
                                'Jumlah layanan ' .
                                $layanan->nama_layanan .
                                ' wajib diisi minimal 1.',
                        ]);
                    }
                }

                $hargaSatuan = (float) $layanan->harga;

                $subtotal = $hargaSatuan * $jumlah;

                $pemesanan->layananTambahan()->create([
                    'id_layanan' => $layanan->id_layanan,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ]);

                $totalLayanan += $subtotal;
            }

            /*
            |--------------------------------------------------------------------------
            | 10. HITUNG TOTAL KESELURUHAN
            |--------------------------------------------------------------------------
            */

            $totalPembayaran = $totalPaket + $totalLayanan;

            $pemesanan->update([
                'total_biaya' => $totalPembayaran,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 11. BUAT PEMBAYARAN AWAL
            |--------------------------------------------------------------------------
            */

            Pembayaran::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'id_user' => $admin->id,
                'tanggal_bayar' => now()->toDateString(),
                'status_pembayaran' => 'Menunggu Pembayaran',
                'metode_pembayaran' => 'Belum Dibayar',
                'nominal' => $totalPembayaran,
            ]);

            return $pemesanan;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | REDIRECT SETELAH BERHASIL
    |--------------------------------------------------------------------------
    */

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Pemesanan berhasil dibuat')
            ->body(
                'Data wisatawan, pemesanan, jadwal, layanan tambahan, dan pembayaran berhasil disimpan.'
            );
    }
}
