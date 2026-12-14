<?php

namespace App\Observers;

use App\Models\Pemesanan;
use App\Models\JadwalKunjungan;
use App\Services\PengukuranSdgService;

class PemesananObserver
{
    private const INDIKATOR_WISATAWAN = 'jumlah wisatawan';
    private const INDIKATOR_PEMESANAN = 'jumlah pemesanan';

    /**
     * Memperbarui indikator yang sudah tersedia.
     */
    private function perbaruiIndikator(?string $tanggal): void
    {
        if (!$tanggal) {
            return;
        }

        $service = app(PengukuranSdgService::class);

        $service->perbaruiIndikatorUntukTanggal(
            self::INDIKATOR_WISATAWAN,
            $tanggal
        );

        $service->perbaruiIndikatorUntukTanggal(
            self::INDIKATOR_PEMESANAN,
            $tanggal
        );
    }

    /**
     * Mengambil tanggal kunjungan dari jadwal.
     */
    private function ambilTanggalJadwal($idJadwal): ?string
    {
        if (!$idJadwal) {
            return null;
        }

        $jadwal = JadwalKunjungan::find($idJadwal);

        return $jadwal?->tanggal?->toDateString()
            ?? ($jadwal?->tanggal ? (string) $jadwal->tanggal : null);
    }

    /**
     * Handle saat pemesanan dibuat.
     */
    public function created(Pemesanan $pemesanan): void
    {
        $tanggal = $this->ambilTanggalJadwal(
            $pemesanan->id_jadwal
        );

        $this->perbaruiIndikator($tanggal);
    }

    /**
     * Handle saat pemesanan diperbarui.
     */
    public function updated(Pemesanan $pemesanan): void
    {
        if (!$pemesanan->wasChanged([
            'id_jadwal',
            'status_pemesanan',
            'status_kunjungan',
            'jumlah_wisatawan',
        ])) {
            return;
        }

        $idJadwalLama = $pemesanan->getRawOriginal('id_jadwal');
        $idJadwalBaru = $pemesanan->id_jadwal;

        $tanggalLama = $this->ambilTanggalJadwal($idJadwalLama);
        $tanggalBaru = $this->ambilTanggalJadwal($idJadwalBaru);

        // Perbarui periode lama jika tanggal jadwal berubah.
        if ($tanggalLama !== $tanggalBaru) {
            $this->perbaruiIndikator($tanggalLama);
        }

        // Perbarui periode baru jika tanggal jadwal berubah
        // atau jika ada perubahan data pemesanan.
        $this->perbaruiIndikator($tanggalBaru);
    }

    /**
     * Handle saat pemesanan dihapus.
     */
    public function deleted(Pemesanan $pemesanan): void
    {
        $tanggal = $this->ambilTanggalJadwal(
            $pemesanan->id_jadwal
        );

        $this->perbaruiIndikator($tanggal);
    }

    /**
     * Handle saat pemesanan dipulihkan.
     */
    public function restored(Pemesanan $pemesanan): void
    {
        $tanggal = $this->ambilTanggalJadwal(
            $pemesanan->id_jadwal
        );

        $this->perbaruiIndikator($tanggal);
    }
}
