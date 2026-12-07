<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengukuranSdg extends Model
{
    protected $table = 'pengukuran_sdg';

    protected $primaryKey = 'id_pengukuran';

    protected $fillable = [
        'id_indikator',
        'jenis_periode',
        'bulan',
        'tahun',
        'keterangan',
        'nilai',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'nilai' => 'decimal:2',
    ];

    public function indikator(): BelongsTo
    {
        return $this->belongsTo(
            IndikatorSdg::class,
            'id_indikator',
            'id_indikator'
        );
    }
}
