
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pihak_penerima', function (Blueprint $table) {
            // Tambahkan index biasa terlebih dahulu
            $table->index(
                'jenis_pihak',
                'pihak_penerima_jenis_pihak_index'
            );
        });

        Schema::table('pihak_penerima', function (Blueprint $table) {
            // Hapus UNIQUE index lama
            $table->dropUnique(
                'pihak_penerima_jenis_pihak_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->unique('jenis_pihak');
        });

        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->dropIndex(
                'pihak_penerima_jenis_pihak_index'
            );
        });
    }
};
