<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    // Relasi ke Pihak Penerima
    public function pihakPenerima(): BelongsTo
    {
        return $this->belongsTo(
            PihakPenerima::class,
            'id_pihak_penerima',
            'id_pihak_penerima'
        );
    }

    // Relasi ke Kategori Layanan
    public function kategoriLayanan(): BelongsTo
    {
        return $this->belongsTo(
            KategoriLayanan::class,
            'id_kategori_layanan',
            'id_kategori_layanan'
        );
    }

    // Relasi ke Satuan Harga
    public function satuanHarga(): BelongsTo
    {
        return $this->belongsTo(
            SatuanHarga::class,
            'id_satuan_harga',
            'id_satuan_harga'
        );
    }

    // Relasi ke Detail Paket Wisata
    public function detailPaketWisata(): HasMany
    {
        return $this->hasMany(
            DetailPaketWisata::class,
            'id_layanan',
            'id_layanan'
        );
    }
}
