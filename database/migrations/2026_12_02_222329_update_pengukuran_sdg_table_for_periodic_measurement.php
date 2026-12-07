<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengukuran_sdg', function (Blueprint $table) {
            // Hapus relasi ke satu pemesanan
            $table->dropForeign(['id_pemesanan']);
            $table->dropColumn('id_pemesanan');

            // Tambahkan jenis periode
            $table->string('jenis_periode', 20)
                ->after('id_indikator');

            // Tambahkan bulan (nullable untuk pengukuran tahunan)
            $table->unsignedTinyInteger('bulan')
                ->nullable()
                ->after('jenis_periode');

            // Tambahkan tahun pengukuran
            $table->unsignedSmallInteger('tahun')
                ->after('bulan');

            // Hapus kolom periode lama
            $table->dropColumn('periode');
        });
    }

    public function down(): void
    {
        Schema::table('pengukuran_sdg', function (Blueprint $table) {
            $table->string('periode')->nullable();

            $table->unsignedBigInteger('id_pemesanan')
                ->nullable();

            $table->foreign('id_pemesanan')
                ->references('id_pemesanan')
                ->on('pemesanans')
                ->cascadeOnDelete();

            $table->dropColumn([
                'jenis_periode',
                'bulan',
                'tahun',
            ]);
        });
    }
};
