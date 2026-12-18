
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_prediksi_pendapatans', function (Blueprint $table) {
            $table->id('id_hasil_prediksi_pendapatan');
            $table->year('tahun')->unique();
            $table->json('hasil_prediksi');
            $table->text('analisis')->nullable();
            $table->integer('jumlah_data_historis')->default(0);
            $table->string('sumber')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_prediksi_pendapatans');
    }
};
