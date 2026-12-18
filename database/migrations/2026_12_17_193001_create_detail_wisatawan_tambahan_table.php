
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_wisatawan_tambahan', function (Blueprint $table) {
            $table->id('id_detail_wisatawan_tambahan');

            $table->unsignedBigInteger('id_pemesanan');
            $table->unsignedBigInteger('id_user');

            $table->integer('jumlah_tambahan');
            $table->decimal('harga_per_orang', 12, 2);
            $table->decimal('total_biaya', 12, 2);

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('id_pemesanan')
                ->references('id_pemesanan')
                ->on('pemesanans')
                ->cascadeOnDelete();

            $table->foreign('id_user')
                ->references('id')
                ->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_wisatawan_tambahan');
    }
};
