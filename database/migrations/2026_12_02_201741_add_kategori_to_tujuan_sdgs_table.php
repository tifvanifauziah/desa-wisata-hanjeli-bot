<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tujuan_sdgs', function (Blueprint $table) {
            $table->foreignId('id_kategori_sdg')
                ->nullable()
                ->after('id_tujuan_sdg')
                ->constrained('kategori_sdgs', 'id_kategori_sdg')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tujuan_sdgs', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_sdg']);
            $table->dropColumn('id_kategori_sdg');
        });
    }
};