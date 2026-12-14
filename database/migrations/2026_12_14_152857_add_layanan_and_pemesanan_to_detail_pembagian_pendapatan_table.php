<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_pembagian_pendapatan', 'id_layanan')) {
                $table->unsignedBigInteger('id_layanan')->nullable();
            }

            if (!Schema::hasColumn('detail_pembagian_pendapatan', 'nama_layanan')) {
                $table->string('nama_layanan')->nullable();
            }

            if (!Schema::hasColumn('detail_pembagian_pendapatan', 'nama_pihak_penerima')) {
                $table->string('nama_pihak_penerima')->nullable();
            }
        });

        if (!Schema::hasColumn('detail_pembagian_pendapatan', 'id_layanan')) {
            return;
        }
    }

    public function down(): void
    {

    }
};