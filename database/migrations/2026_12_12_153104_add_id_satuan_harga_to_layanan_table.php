<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_satuan_harga')
                ->nullable()
                ->after('harga');

            $table->foreign('id_satuan_harga')
                ->references('id_satuan_harga')
                ->on('satuan_hargas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropForeign(['id_satuan_harga']);
            $table->dropColumn('id_satuan_harga');
        });
    }
};
