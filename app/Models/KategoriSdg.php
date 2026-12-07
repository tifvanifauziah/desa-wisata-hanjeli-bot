<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriSdg extends Model
{
    protected $table = 'kategori_sdgs';

    protected $primaryKey = 'id_kategori_sdg';

    protected $fillable = [
        'nama_kategori',
    ];

    public function indikatorSdgs(): HasMany
    {
        return $this->hasMany(
            IndikatorSdg::class,
            'id_kategori_sdg',
            'id_kategori_sdg'
        );
    }
}