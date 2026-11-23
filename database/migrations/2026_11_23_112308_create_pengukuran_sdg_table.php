<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengukuran_sdg', function (Blueprint $table) {
            $table->id('id_pengukuran');

            $table->foreignId('id_indikator')
                ->constrained('indikator_sdg', 'id_indikator')
                ->cascadeOnDelete();

            $table->foreignId('id_pemesanan')
                ->constrained('pemesanans', 'id_pemesanan')
                ->cascadeOnDelete();

            $table->string('periode');
            $table->text('keterangan')->nullable();
            $table->decimal('nilai', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukuran_sdg');
    }
};
