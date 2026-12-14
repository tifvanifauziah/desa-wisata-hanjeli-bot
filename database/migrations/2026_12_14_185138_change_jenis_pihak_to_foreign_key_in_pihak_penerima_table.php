
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah tipe kolom menjadi BIGINT
        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->unsignedBigInteger('jenis_pihak')->change();
        });

        // Tambahkan foreign key
        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->foreign('jenis_pihak')
                ->references('id_jenis_pihak')
                ->on('jenis_pihaks')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        // Hapus foreign key
        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->dropForeign(['jenis_pihak']);
        });

        // Kembalikan tipe kolom menjadi string
        Schema::table('pihak_penerima', function (Blueprint $table) {
            $table->string('jenis_pihak')->change();
        });
    }
};
