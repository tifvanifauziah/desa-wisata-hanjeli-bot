<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pembagian_pendapatan', function (Blueprint $table) {

            $table->id('id_detail_pendapatan');

            $table->unsignedBigInteger('id_pembagian');
            $table->unsignedBigInteger('id_pihak_penerima');

            $table->decimal('nominal_bagian', 15, 2);

            $table->timestamps();

            $table->foreign('id_pembagian')
                ->references('id_pembagian')
                ->on('pembagian_pendapatan')
                ->cascadeOnDelete();

            $table->foreign('id_pihak_penerima')
                ->references('id_pihak_penerima')
                ->on('pihak_penerima')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembagian_pendapatan');
    }
};
