
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id('id_layanan');
            $table->string('nama_layanan');
            $table->decimal('harga', 15, 2);
            $table->unsignedBigInteger('id_pihak_penerima');

            $table->timestamps();

            $table->foreign('id_pihak_penerima')
                ->references('id_pihak_penerima')
                ->on('pihak_penerima')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
