<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPrediksiMusiman extends Model
{
    protected $table = 'hasil_prediksi_musiman';

    protected $primaryKey = 'id_prediksi_musiman';

    protected $fillable = [
        'tahun',
        'hasil_prediksi',
        'analisis',
        'jumlah_data_historis',
        'sumber',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'hasil_prediksi' => 'array',
        'jumlah_data_historis' => 'integer',
    ];
}
