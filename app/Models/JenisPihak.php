<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPihak extends Model
{
    protected $table = 'jenis_pihaks';

    protected $primaryKey = 'id_jenis_pihak';

    protected $fillable = [
        'nama_jenis_pihak',
    ];
}
