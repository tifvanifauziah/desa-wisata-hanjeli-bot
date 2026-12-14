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

    public function jenisMitra(): BelongsTo
    {
        return $this->belongsTo(
            JenisMitra::class,
            'id_jenis_mitra',
            'id_jenis_mitra'
        );
    }

    /**
     * Memperbarui pengukuran SDGs secara otomatis
     * ketika mitra baru ditambahkan.
     */
    protected static function booted(): void
    {
        static::created(function (Mitra $mitra) {
            if (!$mitra->periode_mulai) {
                return;
            }

            app(PengukuranSdgService::class)
                ->perbaruiPengukuranMitraUntukTanggal(
                    $mitra->periode_mulai->toDateString()
                );
        });
    }
}
