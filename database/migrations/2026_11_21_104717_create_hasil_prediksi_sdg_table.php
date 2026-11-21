
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_prediksi_sdg', function (Blueprint $table) {
            $table->id('id_prediksi');
            $table->unsignedBigInteger('id_indikator');
            $table->string('periode');
            $table->decimal('nilai_prediksi', 15, 2);
            $table->date('tanggal_dibuat');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_prediksi_sdg');
    }
};
