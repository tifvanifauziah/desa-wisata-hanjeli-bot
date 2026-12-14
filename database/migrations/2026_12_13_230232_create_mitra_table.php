<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra', function (Blueprint $table) {
            $table->id('id_mitra');

            $table->string('nama_mitra', 150);

            $table->foreignId('id_jenis_mitra')
                ->constrained('jenis_mitra', 'id_jenis_mitra')
                ->restrictOnDelete();

            $table->date('periode_mulai');
            $table->date('periode_selesai')->nullable();

            $table->enum('status_kerja_sama', [
                'Aktif',
                'Tidak Aktif',
                'Berakhir',
            ])->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra');
    }
};
