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
            | 1. VALIDASI ADMIN DAN METODE PEMBAYARAN
            |--------------------------------------------------------------------------
            */

            $admin = Auth::user();

            if (! $admin) {
                throw ValidationException::withMessages([
                    'id_wisatawan' => 'Admin harus login terlebih dahulu.',
                ]);
            }

            // Nama rombongan dibatasi maksimal 100 karakter agar sesuai
            // dengan batas input dan mencegah error data terlalu panjang.
            $namaRombongan = trim((string) ($data['nama_rombongan'] ?? ''));

            if (mb_strlen($namaRombongan) > 100) {
                throw ValidationException::withMessages([
                    'nama_rombongan' => 'Nama rombongan maksimal 100 karakter.',
                ]);
            }

            $namaRombongan = $namaRombongan !== '' ? $namaRombongan : null;

            $metodePembayaran = $data['metode_pembayaran'] ?? null;

            $metodePembayaranValid = [
                'Transfer Bank',
                'Tunai',
                'QRIS',
            ];

            if (! in_array($metodePembayaran, $metodePembayaranValid, true)) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' => 'Metode pembayaran wajib dipilih.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 2. DATA WISATAWAN
            |--------------------------------------------------------------------------
            */

            if ($data['wisatawan_baru'] ?? false) {

                $nomorTelepon = $data['no_telp_wisatawan_baru'];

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
            | 5. CEK KETERSEDIAAN JADWAL DAN KUOTA
            |--------------------------------------------------------------------------
            */

            $jadwals = JadwalKunjungan::query()
                ->whereIn('tanggal', $tanggalKunjungan)
                ->orderBy('tanggal')
                ->lockForUpdate()
                ->get()
                ->keyBy(fn ($jadwal) => Carbon::parse(
                    $jadwal->getRawOriginal('tanggal')
                )->toDateString());

            if ($jadwals->count() !== count($tanggalKunjungan)) {
                throw ValidationException::withMessages([
                    'tanggal_mulai' =>
                        'Jadwal untuk salah satu tanggal kunjungan belum tersedia.',
                ]);
            }

            foreach ($tanggalKunjungan as $tanggal) {

                $jadwal = $jadwals->get($tanggal);

                if ($jadwal->status_jadwal === 'Ditutup') {

                    $tanggalFormat = Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y');

                    $pesan = "Jadwal kunjungan tanggal {$tanggalFormat} sedang ditutup.";

                    Notification::make()
                        ->title('Jadwal Kunjungan Ditutup')
                        ->body($pesan)
                        ->danger()
                        ->persistent()
                        ->send();

                    throw ValidationException::withMessages([
                        'tanggal_mulai' => $pesan,
                    ]);
                }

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

                $sisaKuota = (int) $jadwal->kuota
                    - (int) $jumlahTerpesan;

                /*
                |--------------------------------------------------------------------------
                | NOTIFIKASI KUOTA HABIS ATAU TIDAK MENCUKUPI
                |--------------------------------------------------------------------------
                */

                if ($sisaKuota < $jumlahWisatawan) {

                    $tanggalFormat = Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y');

                    if ($sisaKuota <= 0) {
                        $pesan = "Kuota kunjungan tanggal {$tanggalFormat} sudah habis.";
                    } else {
                        $pesan = "Kuota kunjungan tanggal {$tanggalFormat} tidak mencukupi. Sisa kuota hanya {$sisaKuota} orang, sedangkan jumlah wisatawan yang dipesan {$jumlahWisatawan} orang.";
                    }

                    Notification::make()
                        ->title('Kuota Wisata Tidak Mencukupi')
                        ->body($pesan)
                        ->danger()
                        ->persistent()
                        ->send();

                    throw ValidationException::withMessages([
                        'tanggal_mulai' => $pesan,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. BUAT DATA PEMESANAN
            |--------------------------------------------------------------------------
            */

            $pemesanan = Pemesanan::create([
                'id_wisatawan' => $wisatawan->id_wisatawan,
                'nama_rombongan' => $namaRombongan,
                'id_jadwal' => $jadwals->first()->id_jadwal,
                'id_paket' => $paket->id_paket,
                'tanggal_pesan' => $data['tanggal_pesan'],
                'jumlah_wisatawan' => $jumlahWisatawan,
                'total_biaya' => $totalPaket,
                'status_pemesanan' => 'Menunggu Pembayaran',
                'sumber_pemesanan' => 'Admin',
            ]);

            /*
            |--------------------------------------------------------------------------
            | 7. SIMPAN JADWAL PEMESANAN
            |--------------------------------------------------------------------------
            */

            $pemesanan->jadwals()->attach(
                $jadwals->pluck('id_jadwal')->all()
            );

            /*
            |--------------------------------------------------------------------------
            | 8. SIMPAN LAYANAN TAMBAHAN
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
            | 9. HITUNG TOTAL TAGIHAN
            |--------------------------------------------------------------------------
            */

            $totalTagihan = $totalPaket + $totalLayanan;

            $pemesanan->update([
                'total_biaya' => $totalTagihan,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 10. BUAT DATA PEMBAYARAN
            |--------------------------------------------------------------------------
            */

            Pembayaran::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'tanggal_bayar' => now(),
                'status_pembayaran' => 'Menunggu Verifikasi',
                'metode_pembayaran' => $metodePembayaran,
                'nominal' => $totalTagihan,
                'bukti_pembayaran' => null,
                'alasan_penolakan' => null,
                'keterangan_penolakan' => null,
            ]);

            return $pemesanan;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | 11. REDIRECT SETELAH PEMESANAN BERHASIL
    |--------------------------------------------------------------------------
    */

    protected function getRedirectUrl(): string
    {
        return route('filament.admin.resources.pemesanans.index');
    }

    /*
    |--------------------------------------------------------------------------
    | 12. NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Pemesanan berhasil dibuat')
            ->body(
                'Pemesanan dan data pembayaran berhasil dibuat. Silakan lakukan verifikasi melalui menu Pembayaran.'
            );
    }
}