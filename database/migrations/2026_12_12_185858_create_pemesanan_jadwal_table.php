
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan_jadwal', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_pemesanan');
            $table->unsignedBigInteger('id_jadwal');

            $table->foreign('id_pemesanan')
                ->references('id_pemesanan')
                ->on('pemesanans')
                ->cascadeOnDelete();

            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal_kunjungan')
                ->cascadeOnDelete();

            $table->unique(['id_pemesanan', 'id_jadwal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_jadwal');
    }
};
