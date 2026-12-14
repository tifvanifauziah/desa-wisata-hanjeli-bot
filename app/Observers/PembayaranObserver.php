<?php

namespace App\Observers;

use App\Models\Pembayaran;
use App\Services\PengukuranSdgService;

class PembayaranObserver
{
    private const INDIKATOR_PENDAPATAN = 'total pendapatan';
    private const INDIKATOR_TRANSAKSI = 'jumlah transaksi';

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
            self::INDIKATOR_PENDAPATAN,
            $tanggal
        );

        $service->perbaruiIndikatorUntukTanggal(
            self::INDIKATOR_TRANSAKSI,
            $tanggal
        );
    }

    /**
     * Handle saat pembayaran dibuat.
     */
    public function created(Pembayaran $pembayaran): void
    {
        $this->perbaruiIndikator(
            $pembayaran->tanggal_bayar?->toDateString()
        );
    }

    /**
     * Handle saat pembayaran diperbarui.
     */
    public function updated(Pembayaran $pembayaran): void
    {
        if (!$pembayaran->wasChanged([
            'tanggal_bayar',
            'status_pembayaran',
            'nominal',
        ])) {
            return;
        }

        $tanggalLama = $pembayaran->getRawOriginal('tanggal_bayar');
        $tanggalBaru = $pembayaran->tanggal_bayar?->toDateString();

        if ($tanggalLama) {
            $tanggalLama = substr((string) $tanggalLama, 0, 10);
        }

        // Perbarui periode lama jika tanggal pembayaran berubah.
        if ($tanggalLama !== $tanggalBaru) {
            $this->perbaruiIndikator($tanggalLama);
        }

        // Perbarui periode baru atau periode yang sama.
        $this->perbaruiIndikator($tanggalBaru);
    }

    /**
     * Handle saat pembayaran dihapus.
     */
    public function deleted(Pembayaran $pembayaran): void
    {
        $this->perbaruiIndikator(
            $pembayaran->tanggal_bayar?->toDateString()
        );
    }

    /**
     * Handle saat pembayaran dipulihkan.
     */
    public function restored(Pembayaran $pembayaran): void
    {
        $this->perbaruiIndikator(
            $pembayaran->tanggal_bayar?->toDateString()
        );
    }
}
