
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_layanan_tambahan')
                ->nullable()
                ->after('id_layanan');

            $table->foreign('id_layanan_tambahan')
                ->references('id_layanan_tambahan')
                ->on('layanan_tambahan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_layanan_tambahan']);
            $table->dropColumn('id_layanan_tambahan');
        });
    }
};
