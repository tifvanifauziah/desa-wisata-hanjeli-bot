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
        'id_user',
        'periode',
        'total_pendapatan',
        'tanggal_perhitungan',
    ];

    protected $casts = [
        'total_pendapatan' => 'decimal:2',
        'tanggal_perhitungan' => 'date',
    ];

    // Relasi ke User / Petugas Keuangan
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id'
        );
    }

    // Relasi ke Detail Pembagian Pendapatan
    public function detailPembagianPendapatan(): HasMany
    {
        return $this->hasMany(
            DetailPembagianPendapatan::class,
            'id_pembagian',
            'id_pembagian'
        );
    }

    // Mengambil bulan dari periode (YYYY-MM)
    public function getBulanAttribute(): ?string
    {
        return $this->periode
            ? substr($this->periode, 5, 2)
            : null;
    }

    // Mengambil tahun dari periode (YYYY-MM)
    public function getTahunAttribute(): ?string
    {
        return $this->periode
            ? substr($this->periode, 0, 4)
            : null;
    }
}
