<?php

namespace App\Models;

use App\Models\JenisPihak;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PihakPenerima extends Model
{
    protected $table = 'pihak_penerima';

    protected $primaryKey = 'id_pihak_penerima';

    protected $fillable = [
        'nama_pihak',
        'jenis_pihak',
    ];

    // RELASI JENIS PIHAK
    public function jenisPihak(): BelongsTo
    {
        return $this->belongsTo(
            JenisPihak::class,
            'jenis_pihak',
            'id_jenis_pihak'
        );
    }
}
