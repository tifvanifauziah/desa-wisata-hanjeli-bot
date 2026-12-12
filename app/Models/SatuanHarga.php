<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SatuanHarga extends Model
{
    protected $table = 'satuan_hargas';

    protected $primaryKey = 'id_satuan_harga';

    protected $fillable = [
        'nama_satuan',
    ];

    public function layanans(): HasMany
    {
        return $this->hasMany(
            Layanan::class,
            'id_satuan_harga',
            'id_satuan_harga'
        );
    }
}
