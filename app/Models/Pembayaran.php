<?php

namespace App\Models;

use App\Services\PengukuranSdgService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pemesanan',
        'id_user',
        'id_detail_wisatawan_tambahan',
        'tanggal_bayar',
        'status_pembayaran',
        'bukti_pembayaran',
        'metode_pembayaran',
        'nominal',
        'alasan_penolakan',
        'keterangan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }

    protected array $tanggalSdgLama = [];

    protected function kumpulkanTanggalSdg(): array
    {
        $tanggal = [];

        if ($this->tanggal_bayar) {
            $tanggal[] = $this->tanggal_bayar->toDateString();
        }

        if ($this->pemesanan) {
            $tanggal = array_merge(
                $tanggal,
                $this->pemesanan->jadwals()
                    ->pluck('jadwal_kunjungan.tanggal')
                    ->filter()
                    ->map(fn ($item) => (string) $item)
                    ->all()
            );
        }

        return array_values(array_unique($tanggal));
    }

    protected function perbaruiSdg(array $tanggal): void
    {
        $service = app(PengukuranSdgService::class);

        foreach (array_unique($tanggal) as $item) {
            $service->perbaruiIndikatorPemesananUntukTanggal($item);
            $service->perbaruiIndikatorTransaksiUntukTanggal($item);
        }
    }

    protected static function booted(): void
    {
        static::created(function (Pembayaran $pembayaran) {
            $pembayaran->perbaruiSdg(
                $pembayaran->kumpulkanTanggalSdg()
            );
        });

        static::updating(function (Pembayaran $pembayaran) {
            $pembayaran->tanggalSdgLama =
                $pembayaran->kumpulkanTanggalSdg();
        });

        static::updated(function (Pembayaran $pembayaran) {
            $pembayaran->perbaruiSdg(
                array_merge(
                    $pembayaran->tanggalSdgLama,
                    $pembayaran->kumpulkanTanggalSdg()
                )
            );
        });

        static::deleting(function (Pembayaran $pembayaran) {
            $pembayaran->tanggalSdgLama =
                $pembayaran->kumpulkanTanggalSdg();
        });

        static::deleted(function (Pembayaran $pembayaran) {
            $pembayaran->perbaruiSdg(
                $pembayaran->tanggalSdgLama
            );
        });
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pemesanan::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id'
        );
    }

    public function detailWisatawanTambahan(): BelongsTo
    {
        return $this->belongsTo(
            DetailWisatawanTambahan::class,
            'id_detail_wisatawan_tambahan',
            'id_detail_wisatawan_tambahan'
        );
    }
}
