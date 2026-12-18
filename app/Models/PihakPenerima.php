<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PihakPenerima extends Model
{
    protected $table = 'pihak_penerima';

    protected $primaryKey = 'id_pihak_penerima';

    protected $fillable = [
        'nama_pihak',
        'jenis_pihak',
    ];

    /**
     * Relasi ke jenis pihak.
     * Banyak pihak penerima boleh memiliki jenis yang sama.
     */
    public function jenisPihak(): BelongsTo
    {
        return $this->belongsTo(
            JenisPihak::class,
            'jenis_pihak',
            'id_jenis_pihak'
        );
    }

    /**
     * Relasi banyak layanan untuk satu pihak penerima.
     */
    public function layanans(): BelongsToMany
    {
        return $this->belongsToMany(
            Layanan::class,
            'layanan_pihak_penerima',
            'id_pihak_penerima',
            'id_layanan',
            'id_pihak_penerima',
            'id_layanan'
        );
    }
}
