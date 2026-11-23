<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndikatorSdg extends Model
{
    protected $table = 'indikator_sdg';

    protected $primaryKey = 'id_indikator';

    protected $fillable = [
        'nama_indikator',
        'deskripsi',
        'kategori_sdg',
        'satuan',
    ];
}
