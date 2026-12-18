<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPrediksiPendapatan extends Model
{
    protected $table = 'hasil_prediksi_pendapatans';

    protected $primaryKey = 'id_hasil_prediksi_pendapatan';

    protected $fillable = [
        'tahun',
        'hasil_prediksi',
        'analisis',
        'jumlah_data_historis',
        'sumber',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'hasil_prediksi' => 'array',
            'jumlah_data_historis' => 'integer',
        ];
    }
}
