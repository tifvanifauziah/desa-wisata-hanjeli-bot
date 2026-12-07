<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TABEL INDUK: tidak lagi terikat pada satu pembayaran.
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_pembayaran']);
            $table->dropColumn('id_pembayaran');
        });

        // TABEL DETAIL: satu laporan dapat memiliki banyak pemesanan.
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pemesanan')
                ->nullable()
                ->after('id_pembagian');

            $table->foreign('id_pemesanan')
                ->references('id_pemesanan')
                ->on('pemesanans')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_pemesanan']);
            $table->dropColumn('id_pemesanan');
        });

        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pembayaran')->nullable();

            $table->foreign('id_pembayaran')
                ->references('id_pembayaran')
                ->on('pembayarans')
                ->restrictOnDelete();
        });
    }
};
