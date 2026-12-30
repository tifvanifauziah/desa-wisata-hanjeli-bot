<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pembayaran')
                ->after('id_pembagian');

            $table->foreign('id_pembayaran')
                ->references('id_pembayaran')
                ->on('pembayarans')
                ->restrictOnDelete();

            $table->unique('id_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_pembayaran']);
            $table->dropUnique(['id_pembayaran']);
            $table->dropColumn('id_pembayaran');
        });
    }
};