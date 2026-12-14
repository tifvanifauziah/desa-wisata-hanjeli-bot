<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisMitra extends Model
{
    protected $table = 'jenis_mitra';

    protected $primaryKey = 'id_jenis_mitra';

    protected $fillable = [
        'nama_jenis_mitra',
    ];

    public function mitras(): HasMany
    {
        return $this->hasMany(Mitra::class, 'id_jenis_mitra', 'id_jenis_mitra');
    }
}
