<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembagianPendapatan extends Model
{
    protected $table = 'pembagian_pendapatan';

    protected $primaryKey = 'id_pembagian';

    protected $fillable = [
        'id_pembayaran',
        'id_user',
        'periode',
        'total_pendapatan',
        'tanggal_perhitungan',
    ];

    protected $casts = [
        'total_pendapatan' => 'decimal:2',
        'tanggal_perhitungan' => 'date',
    ];

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(
            Pembayaran::class,
            'id_pembayaran',
            'id_pembayaran'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id'
        );
    }

    public function detailPembagianPendapatan(): HasMany
    {
        return $this->hasMany(
            DetailPembagianPendapatan::class,
            'id_pembagian',
            'id_pembagian'
        );
    }
}
