<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    public function wisatawan(): BelongsTo
    {
        return $this->belongsTo(
            Wisatawan::class,
            'id_wisatawan',
            'id_wisatawan'
        );
    }

    public function jadwalKunjungan(): BelongsTo
    {
        return $this->belongsTo(
            JadwalKunjungan::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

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

    public function paketWisata(): BelongsTo
    {
        return $this->belongsTo(
            PaketWisata::class,
            'id_paket',
            'id_paket'
        );
    }

    // Relasi lama tetap dipertahankan
    // untuk menjaga kompatibilitas fitur yang sudah berjalan.
    public function pembayaran(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    // Relasi baru: satu pemesanan dapat memiliki banyak transaksi.
    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    public function layananTambahan(): HasMany
    {
        return $this->hasMany(
            LayananTambahan::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    // Menghitung total harga paket.
    public function getTotalHargaPaketAttribute(): float
    {
        return (float) ($this->paketWisata?->harga ?? 0)
            * (int) $this->jumlah_wisatawan;
    }

    // Menghitung total layanan tambahan.
    public function getTotalLayananAttribute(): float
    {
        return (float) $this->layananTambahan()->sum('subtotal');
    }

    // Menghitung total seluruh tagihan.
    public function getTotalTagihanAttribute(): float
    {
        return $this->total_harga_paket + $this->total_layanan;
    }

    // Menghitung jumlah pembayaran yang sudah diverifikasi.
    public function getTotalTerbayarAttribute(): float
    {
        return (float) $this->pembayarans()
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');
    }

    // Menghitung sisa tagihan.
    public function getSisaTagihanAttribute(): float
    {
        return max(
            0,
            $this->total_tagihan - $this->total_terbayar
        );
    }
}
