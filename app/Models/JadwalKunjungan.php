<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKunjungan extends Model
{
    protected $table = 'jadwal_kunjungan';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'tanggal',
        'kuota',
        'status_jadwal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kuota' => 'integer',
    ];

    public function pemesanans()
    {
         return $this->belongsToMany(
        Pemesanan::class,
        'pemesanan_jadwal',
        'id_jadwal',
        'id_pemesanan',
        'id_jadwal',
        'id_pemesanan'
    );
    }
}
