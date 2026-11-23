<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengukuranSdg extends Model
{
    protected $table = 'pengukuran_sdg';

    protected $primaryKey = 'id_pengukuran';

    protected $fillable = [
        'id_indikator',
        'id_pemesanan',
        'periode',
        'keterangan',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    public function indikator()
    {
        return $this->belongsTo(
            IndikatorSdg::class,
            'id_indikator',
            'id_indikator'
        );
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }
}
