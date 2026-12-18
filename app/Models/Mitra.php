<?php

namespace App\Models;

use App\Services\PengukuranSdgService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mitra extends Model
{
    protected $table = 'mitra';

    protected $primaryKey = 'id_mitra';

    protected $fillable = [
        'nama_mitra',
        'id_jenis_mitra',
        'periode_mulai',
        'periode_selesai',
        'status_kerja_sama',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
    ];

    protected ?string $tanggalSdgLama = null;

    protected static function booted(): void
    {
        static::created(function (Mitra $mitra) {
            $mitra->perbaruiSdg($mitra->periode_mulai);
        });

        static::updating(function (Mitra $mitra) {
            $mitra->tanggalSdgLama = $mitra->getOriginal('periode_mulai');
        });

        static::updated(function (Mitra $mitra) {
            $mitra->perbaruiSdg($mitra->tanggalSdgLama);
            $mitra->perbaruiSdg($mitra->periode_mulai);
        });

        static::deleting(function (Mitra $mitra) {
            $mitra->tanggalSdgLama = $mitra->periode_mulai?->toDateString();
        });

        static::deleted(function (Mitra $mitra) {
            $mitra->perbaruiSdg($mitra->tanggalSdgLama);
        });
    }

    protected function perbaruiSdg($tanggal): void
    {
        if (!$tanggal) {
            return;
        }

        app(PengukuranSdgService::class)
            ->perbaruiPengukuranMitraUntukTanggal(
                $tanggal
            );
    }

    public function jenisMitra(): BelongsTo
    {
        return $this->belongsTo(
            JenisMitra::class,
            'id_jenis_mitra',
            'id_jenis_mitra'
        );
    }
}
