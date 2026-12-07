<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tujuan_sdgs', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_sdg']);
            $table->dropUnique(['id_kategori_sdg', 'nomor_tujuan']);
            $table->dropColumn('id_kategori_sdg');

            $table->unique('nomor_tujuan');
        });
    }

    public function down(): void
    {
        Schema::table('tujuan_sdgs', function (Blueprint $table) {
            $table->dropUnique(['nomor_tujuan']);

            $table->foreignId('id_kategori_sdg')
                ->nullable()
                ->constrained('kategori_sdgs', 'id_kategori_sdg')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unique(['id_kategori_sdg', 'nomor_tujuan']);
        });
    }
};