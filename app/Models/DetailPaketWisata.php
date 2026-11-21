<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPaketWisata extends Model
{
    protected $table = 'detail_paket_wisata';

    protected $primaryKey = 'id_detail_paket_wisata';

    protected $fillable = [
        'id_paket_wisata',
        'id_layanan',
        'harga',
        'subtotal',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function paketWisata(): BelongsTo
    {
        return $this->belongsTo(
            PaketWisata::class,
            'id_paket_wisata',
            'id_paket'
        );
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(
            Layanan::class,
            'id_layanan',
            'id_layanan'
        );
    }
}
