<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id('id_pemesanan');

            $table->unsignedBigInteger('id_wisatawan');
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_paket');

            $table->date('tanggal_pesan');
            $table->integer('jumlah_wisatawan');
            $table->decimal('total_biaya', 12, 2);
            $table->string('status_pemesanan');

            $table->timestamps();

            $table->foreign('id_wisatawan')
                    ->references('id_wisatawan')
                    ->on('wisatawans');

            $table->foreign('id_jadwal')
                    ->references('id_jadwal')
                    ->on('jadwal_kunjungan');

            $table->foreign('id_paket')
                    ->references('id_paket')
                    ->on('paket_wisata');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};