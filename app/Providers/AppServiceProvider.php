<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\JadwalKunjungan;
use App\Observers\PemesananObserver;
use App\Observers\PembayaranObserver;
use App\Observers\JadwalKunjunganObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Pemesanan::observe(PemesananObserver::class);
        Pembayaran::observe(PembayaranObserver::class);
        JadwalKunjungan::observe(JadwalKunjunganObserver::class);
    }
}
