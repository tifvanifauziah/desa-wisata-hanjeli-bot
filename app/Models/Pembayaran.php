<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pemesanan',
        'id_user',
        'tanggal_bayar',
        'status_pembayaran',
        'bukti_pembayaran',
        'metode_pembayaran',
        'nominal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }
}
