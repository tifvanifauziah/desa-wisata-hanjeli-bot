<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_layanan', function (Blueprint $table) {
            $table->id('id_kategori_layanan');
            $table->string('nama_kategori');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::table('layanan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kategori_layanan')
                ->nullable()
                ->after('id_layanan');

            $table->foreign('id_kategori_layanan')
                ->references('id_kategori_layanan')
                ->on('kategori_layanan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropForeign(['id_kategori_layanan']);
            $table->dropColumn('id_kategori_layanan');
        });

        Schema::dropIfExists('kategori_layanan');
    }
};
