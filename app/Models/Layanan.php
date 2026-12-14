<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'nama_layanan',
        'id_pihak_penerima',
        'id_kategori_layanan',
        'harga',
        'id_satuan_harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function pihakPenerima(): BelongsTo
    {
        return $this->belongsTo(
            PihakPenerima::class,
            'id_pihak_penerima',
            'id_pihak_penerima'
        );
    }

    public function pihakPenerimas(): BelongsToMany
    {
        return $this->belongsToMany(
            PihakPenerima::class,
            'layanan_pihak_penerima',
            'id_layanan',
            'id_pihak_penerima',
            'id_layanan',
            'id_pihak_penerima'
        );
    }

    public function kategoriLayanan(): BelongsTo
    {
        return $this->belongsTo(
            KategoriLayanan::class,
            'id_kategori_layanan',
            'id_kategori_layanan'
        );
    }
    public function satuanHarga(): BelongsTo
    {
        return $this->belongsTo(
            SatuanHarga::class,
            'id_satuan_harga',
            'id_satuan_harga'
        );
    }


    public function detailPaketWisata(): HasMany
    {
        return $this->hasMany(
            DetailPaketWisata::class,
            'id_layanan',
            'id_layanan'
        );
    }
}
