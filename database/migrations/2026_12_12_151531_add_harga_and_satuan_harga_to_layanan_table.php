<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->decimal('harga', 15, 2)
                ->nullable()
                ->after('nama_layanan');

            $table->string('satuan_harga', 50)
                ->nullable()
                ->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn(['harga', 'satuan_harga']);
        });
    }
};
