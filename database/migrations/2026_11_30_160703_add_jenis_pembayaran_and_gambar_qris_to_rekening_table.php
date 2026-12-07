<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rekening', function (Blueprint $table) {
            $table->enum('jenis_pembayaran', [
                'Transfer Bank',
                'QRIS',
            ])->default('Transfer Bank')->after('id_rekening');

            $table->string('gambar_qris')->nullable()->after('atas_nama');
        });
    }

    public function down(): void
    {
        Schema::table('rekening', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_pembayaran',
                'gambar_qris',
            ]);
        });
    }
};
