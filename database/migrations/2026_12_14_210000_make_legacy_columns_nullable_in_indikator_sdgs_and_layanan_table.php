
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom satuan sudah digantikan oleh id_satuan.
        // Jika masih ada pada database lama, ubah menjadi nullable.
        if (Schema::hasColumn('indikator_sdgs', 'satuan')) {
            Schema::table('indikator_sdgs', function (Blueprint $table) {
                $table->string('satuan')->nullable()->change();
            });
        }

        // Membuat relasi pihak penerima menjadi nullable.
        if (Schema::hasColumn('layanan', 'id_pihak_penerima')) {
            Schema::table('layanan', function (Blueprint $table) {
                $table->unsignedBigInteger('id_pihak_penerima')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan kolom menjadi NOT NULL
        // untuk menghindari masalah pada data yang sudah ada.
    }
};
