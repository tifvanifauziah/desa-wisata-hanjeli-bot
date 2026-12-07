<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_layanan')->nullable();
            $table->unsignedBigInteger('id_pihak_penerima')->nullable();

            $table->foreign('id_layanan')
                ->references('id_layanan')
                ->on('layanan')
                ->restrictOnDelete();

            $table->foreign('id_pihak_penerima')
                ->references('id_pihak_penerima')
                ->on('pihak_penerima')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_layanan']);
            $table->dropForeign(['id_pihak_penerima']);
            $table->dropColumn(['id_layanan', 'id_pihak_penerima']);
        });
    }
};