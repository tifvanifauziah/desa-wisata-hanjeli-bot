<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Wisatawan;
use App\Models\JadwalKunjungan;
use App\Models\PaketWisata;

class Pemesanan extends Model
{
    protected $table = 'pemesanans';

    protected $primaryKey = 'id_pemesanan';

    protected $fillable = [
        'id_wisatawan',
        'id_jadwal',
        'id_paket',
        'tanggal_pesan',
        'jumlah_wisatawan',
        'total_biaya',
        'status_pemesanan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function wisatawan()
    {
        return $this->belongsTo(Wisatawan::class, 'id_wisatawan', 'id_wisatawan');
    }

    public function jadwalKunjungan()
    {
        return $this->belongsTo(JadwalKunjungan::class, 'id_jadwal', 'id_jadwal');
    }

    public function paketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'id_paket', 'id_paket');
    }
}
