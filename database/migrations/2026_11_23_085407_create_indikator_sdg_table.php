<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_sdg', function (Blueprint $table) {
            $table->id('id_indikator');
            $table->string('nama_indikator');
            $table->text('deskripsi');
            $table->string('kategori_sdg');
            $table->string('satuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_sdg');
    }
};
