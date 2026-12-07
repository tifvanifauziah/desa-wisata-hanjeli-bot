<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->string('nama_layanan')->nullable()->change();
            $table->string('nama_pihak_penerima')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak dikembalikan menjadi NOT NULL karena data laporan
        // bulanan baru tidak menggunakan kedua kolom lama ini.
    }
};