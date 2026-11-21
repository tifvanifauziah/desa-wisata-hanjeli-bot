<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PihakPenerima extends Model
{
    protected $table = 'pihak_penerima';

    protected $primaryKey = 'id_pihak_penerima';

    protected $fillable = [
        'nama_pihak',
        'jenis_pihak',
        'keterangan',
    ];
}
