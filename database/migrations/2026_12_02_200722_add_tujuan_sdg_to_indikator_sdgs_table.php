<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indikator_sdgs', function (Blueprint $table) {
            $table->string('tujuan_sdg')
                ->nullable()
                ->after('id_kategori_sdg');
        });
    }

    public function down(): void
    {
        Schema::table('indikator_sdgs', function (Blueprint $table) {
            $table->dropColumn('tujuan_sdg');
        });
    }
};