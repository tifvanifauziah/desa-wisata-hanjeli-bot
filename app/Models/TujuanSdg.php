<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TujuanSdg extends Model
{
    protected $table = 'tujuan_sdgs';

    protected $primaryKey = 'id_tujuan_sdg';

    protected $fillable = [
        'id_kategori_sdg',
        'nomor_tujuan',
        'nama_tujuan',
    ];

    public function kategoriSdg(): BelongsTo
    {
        return $this->belongsTo(
            KategoriSdg::class,
            'id_kategori_sdg',
            'id_kategori_sdg'
        );
    }

    public function indikatorSdgs(): HasMany
    {
        return $this->hasMany(
            IndikatorSdg::class,
            'id_tujuan_sdg',
            'id_tujuan_sdg'
        );
    }
}