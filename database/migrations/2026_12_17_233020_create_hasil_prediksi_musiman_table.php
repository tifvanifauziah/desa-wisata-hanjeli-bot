
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_prediksi_musiman', function (Blueprint $table) {
            $table->id('id_prediksi_musiman');

            $table->year('tahun');

            $table->json('hasil_prediksi');

            $table->text('analisis')->nullable();

            $table->unsignedInteger('jumlah_data_historis')->default(0);

            $table->string('sumber')->default('Gemini AI');

            $table->timestamps();

            $table->unique('tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_prediksi_musiman');
    }
};
