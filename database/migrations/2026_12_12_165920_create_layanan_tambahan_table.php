<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_tambahan', function (Blueprint $table) {
            $table->id('id_layanan_tambahan');

            $table->unsignedBigInteger('id_pemesanan');
            $table->unsignedBigInteger('id_layanan');

            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            $table->foreign('id_pemesanan')
                ->references('id_pemesanan')
                ->on('pemesanans')
                ->cascadeOnDelete();

            $table->foreign('id_layanan')
                ->references('id_layanan')
                ->on('layanan')
                ->restrictOnDelete();

            $table->unique(['id_pemesanan', 'id_layanan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_tambahan');
    }
};
