<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPrediksiSdg extends Model
{
    protected $table = 'hasil_prediksi_sdg';

    protected $primaryKey = 'id_prediksi';

    protected $fillable = [
        'id_indikator',
        'periode',
        'nilai_prediksi',
        'tanggal_dibuat',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_prediksi' => 'decimal:2',
            'tanggal_dibuat' => 'date',
        ];
    }
}
