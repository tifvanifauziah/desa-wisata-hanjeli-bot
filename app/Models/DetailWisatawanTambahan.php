<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailWisatawanTambahan extends Model
{
    protected $table = 'detail_wisatawan_tambahan';
    protected $primaryKey = 'id_detail_wisatawan_tambahan';

    protected $fillable = [
        'id_pemesanan', 'id_user', 'jumlah_tambahan',
        'harga_per_orang', 'total_biaya', 'catatan',
    ];

    protected $casts = [
        'jumlah_tambahan' => 'integer',
        'harga_per_orang' => 'decimal:2',
        'total_biaya' => 'decimal:2',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_detail_wisatawan_tambahan', 'id_detail_wisatawan_tambahan');
    }
}
