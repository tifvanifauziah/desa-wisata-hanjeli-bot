<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKunjungan extends Model
{
    protected $table = 'jadwal_kunjungan';

    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'tanggal',
        'status_jadwal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pemesanans()
    {
        return $this->hasMany(
            Pemesanan::class,
            'id_jadwal',
            'id_jadwal'
        );
    }
}
