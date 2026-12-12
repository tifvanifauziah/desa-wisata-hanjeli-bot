<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Wisatawan;
use App\Models\JadwalKunjungan;
use App\Models\PaketWisata;
use App\Models\Pembayaran;
use App\Models\LayananTambahan;

class Pemesanan extends Model
{
    protected $table = 'pemesanans';

    protected $primaryKey = 'id_pemesanan';

    protected $fillable = [
        'id_wisatawan',
        'nama_rombongan',
        'id_jadwal',
        'id_paket',
        'tanggal_pesan',
        'jumlah_wisatawan',
        'total_biaya',
        'status_pemesanan',
        'status_kunjungan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function wisatawan()
    {
        return $this->belongsTo(
            Wisatawan::class,
            'id_wisatawan',
            'id_wisatawan'
        );
    }

    // Relasi ke satu jadwal utama (kompatibilitas kode lama)
    public function jadwalKunjungan()
    {
        return $this->belongsTo(
            JadwalKunjungan::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    // Relasi ke banyak jadwal melalui tabel pivot
    public function jadwals()
    {
        return $this->belongsToMany(
            JadwalKunjungan::class,
            'pemesanan_jadwal',
            'id_pemesanan',
            'id_jadwal',
            'id_pemesanan',
            'id_jadwal'
        );
    }

    public function paketWisata()
    {
        return $this->belongsTo(
            PaketWisata::class,
            'id_paket',
            'id_paket'
        );
    }

    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    // Relasi ke Layanan Tambahan
    public function layananTambahan(): HasMany
    {
        return $this->hasMany(
            LayananTambahan::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }
}
