<?php

namespace App\Models;

use App\Services\PengukuranSdgService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'sumber_pemesanan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    protected array $tanggalSdgLama = [];

    protected function tanggalJadwalSdg(): array
    {
        return $this->jadwals()
            ->pluck('jadwal_kunjungan.tanggal')
            ->filter()
            ->map(fn ($tanggal) => (string) $tanggal)
            ->unique()
            ->values()
            ->all();
    }

    protected function tanggalPembayaranSdg(): array
    {
        return $this->pembayarans()
            ->whereNotNull('tanggal_bayar')
            ->pluck('tanggal_bayar')
            ->map(fn ($tanggal) => \Carbon\Carbon::parse($tanggal)->toDateString())
            ->unique()
            ->values()
            ->all();
    }

    protected function perbaruiSdg(
        array $tanggalJadwal,
        array $tanggalPembayaran = []
    ): void {
        $service = app(PengukuranSdgService::class);

        foreach (array_unique($tanggalJadwal) as $tanggal) {
            $service->perbaruiIndikatorPemesananUntukTanggal($tanggal);
        }

        foreach (array_unique($tanggalPembayaran) as $tanggal) {
            $service->perbaruiIndikatorTransaksiUntukTanggal($tanggal);
        }
    }

    protected static function booted(): void
    {
        static::created(function (Pemesanan $pemesanan) {
            $pemesanan->perbaruiSdg(
                $pemesanan->tanggalJadwalSdg(),
                $pemesanan->tanggalPembayaranSdg()
            );
        });

        static::updating(function (Pemesanan $pemesanan) {
            $pemesanan->tanggalSdgLama = array_merge(
                $pemesanan->tanggalJadwalSdg(),
                $pemesanan->tanggalPembayaranSdg()
            );
        });

        static::updated(function (Pemesanan $pemesanan) {
            $pemesanan->perbaruiSdg(
                array_merge(
                    $pemesanan->tanggalSdgLama,
                    $pemesanan->tanggalJadwalSdg()
                ),
                $pemesanan->tanggalPembayaranSdg()
            );
        });

        static::deleting(function (Pemesanan $pemesanan) {
            $pemesanan->tanggalSdgLama = array_merge(
                $pemesanan->tanggalJadwalSdg(),
                $pemesanan->tanggalPembayaranSdg()
            );
        });

        static::deleted(function (Pemesanan $pemesanan) {
            $pemesanan->perbaruiSdg(
                $pemesanan->tanggalSdgLama
            );
        });
    }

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

    public function pembayaran(): HasOne
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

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

    public function detailWisatawanTambahan(): HasMany
    {
        return $this->hasMany(
            DetailWisatawanTambahan::class,
            'id_pemesanan',
            'id_pemesanan'
        );
    }

    public function getTotalHargaPaketAttribute(): float
    {
        return (float) ($this->paketWisata?->harga ?? 0)
            * (int) $this->jumlah_wisatawan;
    }

    public function getTotalLayananAttribute(): float
    {
        return (float) $this->layananTambahan()->sum('subtotal');
    }

    public function getTotalTagihanAttribute(): float
    {
        return $this->total_harga_paket + $this->total_layanan;
    }

    public function getTotalTerbayarAttribute(): float
    {
        return (float) $this->pembayarans()
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(
            0,
            $this->total_tagihan - $this->total_terbayar
        );
    }
}
