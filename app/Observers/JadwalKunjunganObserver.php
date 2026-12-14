<?php

namespace App\Observers;

use App\Models\JadwalKunjungan;
use App\Services\PengukuranSdgService;

class JadwalKunjunganObserver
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
     * Handle saat jadwal dibuat.
     */
    public function created(JadwalKunjungan $jadwalKunjungan): void
    {
        // Tidak membuat pengukuran baru.
    }

    /**
     * Handle saat tanggal jadwal diperbarui.
     */
    public function updated(JadwalKunjungan $jadwalKunjungan): void
    {
        if (!$jadwalKunjungan->wasChanged('tanggal')) {
            return;
        }

        $tanggalLama = $jadwalKunjungan->getRawOriginal('tanggal');
        $tanggalBaru = $jadwalKunjungan->tanggal?->toDateString();

        if ($tanggalLama) {
            $tanggalLama = substr((string) $tanggalLama, 0, 10);
        }

        // Perbarui periode lama.
        $this->perbaruiIndikator($tanggalLama);

        // Perbarui periode baru jika tanggal berubah.
        if ($tanggalBaru !== $tanggalLama) {
            $this->perbaruiIndikator($tanggalBaru);
        }
    }

    /**
     * Handle saat jadwal dihapus.
     */
    public function deleted(JadwalKunjungan $jadwalKunjungan): void
    {
        $this->perbaruiIndikator(
            $jadwalKunjungan->tanggal?->toDateString()
        );
    }

    /**
     * Handle saat jadwal dipulihkan.
     */
    public function restored(JadwalKunjungan $jadwalKunjungan): void
    {
        $this->perbaruiIndikator(
            $jadwalKunjungan->tanggal?->toDateString()
        );
    }
}
