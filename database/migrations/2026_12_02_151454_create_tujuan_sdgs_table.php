<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tujuan_sdgs', function (Blueprint $table) {
            $table->id('id_tujuan_sdg');

            $table->foreignId('id_kategori_sdg')
                ->constrained('kategori_sdgs', 'id_kategori_sdg')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unsignedTinyInteger('nomor_tujuan');
            $table->string('nama_tujuan');

            $table->timestamps();

            $table->unique(
                ['id_kategori_sdg', 'nomor_tujuan']
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tujuan_sdgs');
    }
};