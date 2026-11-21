<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPembagianPendapatan extends Model
{
    protected $table = 'detail_pembagian_pendapatan';

    protected $primaryKey = 'id_detail_pendapatan';

    protected $fillable = [
        'id_pembagian',
        'id_pihak_penerima',
        'nominal_bagian',
    ];

    protected $casts = [
        'nominal_bagian' => 'decimal:2',
    ];

    public function pembagianPendapatan(): BelongsTo
    {
        return $this->belongsTo(
            PembagianPendapatan::class,
            'id_pembagian',
            'id_pembagian'
        );
    }

    public function pihakPenerima(): BelongsTo
    {
        return $this->belongsTo(
            PihakPenerima::class,
            'id_pihak_penerima',
            'id_pihak_penerima'
        );
    }
}
