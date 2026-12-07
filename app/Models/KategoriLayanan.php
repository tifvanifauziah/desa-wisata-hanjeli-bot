<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriLayanan extends Model
{
    protected $table = 'kategori_layanan';

    protected $primaryKey = 'id_kategori_layanan';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function layanan(): HasMany
    {
        return $this->hasMany(
            Layanan::class,
            'id_kategori_layanan',
            'id_kategori_layanan'
        );
    }
}