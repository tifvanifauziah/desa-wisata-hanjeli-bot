<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->string('nama_layanan')->nullable();
            $table->string('nama_pihak_penerima')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->dropColumn([
                'nama_layanan',
                'nama_pihak_penerima',
            ]);
        });
    }
};
