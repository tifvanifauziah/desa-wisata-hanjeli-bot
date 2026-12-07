<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndikatorSdg extends Model
{
    protected $table = 'indikator_sdgs';

    protected $primaryKey = 'id_indikator';

    protected $fillable = [
        'nama_indikator',
        'deskripsi',
        'id_kategori_sdg',
        'tujuan_sdg',
        'id_satuan',
    ];

    public function kategoriSdg(): BelongsTo
    {
        return $this->belongsTo(
            KategoriSdg::class,
            'id_kategori_sdg',
            'id_kategori_sdg'
        );
    }

    public function satuanSdg(): BelongsTo
    {
        return $this->belongsTo(
            SatuanSdg::class,
            'id_satuan',
            'id_satuan'
        );
    }
}
