<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * decimal(10,2) hanya muat sampai 99.999.999, sehingga pengukuran
     * Total Pendapatan gagal disimpan. Disamakan dengan kolom uang lainnya.
     */
    public function up(): void
    {
        Schema::table('pengukuran_sdg', function (Blueprint $table) {
            $table->decimal('nilai', 15, 2)->change();
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->decimal('total_biaya', 15, 2)->change();
        });
    }

    public function down(): void
    {
        // Tidak diperkecil lagi agar nilai yang besar tidak rusak.
    }
};
