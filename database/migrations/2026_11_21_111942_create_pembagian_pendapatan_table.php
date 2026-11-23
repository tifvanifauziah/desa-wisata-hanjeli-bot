<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembagian_pendapatan', function (Blueprint $table) {

            $table->id('id_pembagian');

            $table->unsignedBigInteger('id_pembayaran');
            $table->unsignedBigInteger('id_user');

            $table->string('periode', 7);
            $table->decimal('total_pendapatan', 15, 2);
            $table->date('tanggal_perhitungan');

            $table->timestamps();

            $table->foreign('id_pembayaran')
                ->references('id_pembayaran')
                ->on('pembayarans')
                ->restrictOnDelete();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembagian_pendapatan');
    }
};
