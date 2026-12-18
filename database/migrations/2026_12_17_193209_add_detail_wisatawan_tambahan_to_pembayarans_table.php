<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->date('tanggal_bayar')->nullable()->change();

            $table->unsignedBigInteger('id_detail_wisatawan_tambahan')
                ->nullable()
                ->after('id_pemesanan');

            $table->foreign('id_detail_wisatawan_tambahan')
                ->references('id_detail_wisatawan_tambahan')
                ->on('detail_wisatawan_tambahan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropForeign(['id_detail_wisatawan_tambahan']);
            $table->dropColumn('id_detail_wisatawan_tambahan');

            $table->date('tanggal_bayar')->nullable(false)->change();
        });
    }
};