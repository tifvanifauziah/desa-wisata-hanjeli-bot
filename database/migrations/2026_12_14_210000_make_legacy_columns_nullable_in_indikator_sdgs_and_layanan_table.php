<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom lama ini sudah digantikan oleh id_satuan dan tabel
     * layanan_pihak_penerima, sehingga form tidak lagi mengisinya.
     */
    public function up(): void
    {
        Schema::table('indikator_sdgs', function (Blueprint $table) {
            $table->string('satuan')->nullable()->change();
        });

        Schema::table('layanan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pihak_penerima')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Dibiarkan nullable: data baru dapat berisi NULL pada kolom ini.
    }
};
