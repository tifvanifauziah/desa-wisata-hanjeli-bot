<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('indikator_sdg', 'indikator_sdgs');

        Schema::table('indikator_sdgs', function (Blueprint $table) {
            $table->foreignId('id_kategori_sdg')
                ->nullable()
                ->after('deskripsi')
                ->constrained('kategori_sdgs', 'id_kategori_sdg');

            $table->dropColumn('kategori_sdg');
        });
    }

    public function down(): void
    {
        Schema::table('indikator_sdgs', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_sdg']);
            $table->dropColumn('id_kategori_sdg');

            $table->string('kategori_sdg')->nullable();
        });

        Schema::rename('indikator_sdgs', 'indikator_sdg');
    }
};