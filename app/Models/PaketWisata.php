<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketWisata extends Model
{
    protected $table = 'paket_wisata';

    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
        'fasilitas',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function detailPaketWisata(): HasMany
    {
        return $this->hasMany(
            DetailPaketWisata::class,
            'id_paket_wisata',
            'id_paket'
        );
    }
}
