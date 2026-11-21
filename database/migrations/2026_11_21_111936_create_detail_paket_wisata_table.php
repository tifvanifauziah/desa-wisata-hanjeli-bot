<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_paket_wisata', function (Blueprint $table) {

            $table->id('id_detail_paket_wisata');

            $table->unsignedBigInteger('id_paket_wisata');
            $table->unsignedBigInteger('id_layanan');

            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            $table->foreign('id_paket_wisata')
                ->references('id_paket')
                ->on('paket_wisata')
                ->cascadeOnDelete();

            $table->foreign('id_layanan')
                ->references('id_layanan')
                ->on('layanan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_paket_wisata');
    }
};
