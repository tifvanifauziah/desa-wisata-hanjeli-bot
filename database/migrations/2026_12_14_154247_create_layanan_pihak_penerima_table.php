<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_pihak_penerima', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_layanan');
            $table->unsignedBigInteger('id_pihak_penerima');

            $table->unique([
                'id_layanan',
                'id_pihak_penerima',
            ]);

            $table->foreign('id_layanan')
                ->references('id_layanan')
                ->on('layanan')
                ->cascadeOnDelete();

            $table->foreign('id_pihak_penerima')
                ->references('id_pihak_penerima')
                ->on('pihak_penerima')
                ->restrictOnDelete();
        });

        // Pindahkan relasi penerima lama ke tabel penghubung.
        DB::table('layanan')
            ->whereNotNull('id_pihak_penerima')
            ->get()
            ->each(function ($layanan) {
                DB::table('layanan_pihak_penerima')->insertOrIgnore([
                    'id_layanan' => $layanan->id_layanan,
                    'id_pihak_penerima' => $layanan->id_pihak_penerima,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_pihak_penerima');
    }
};