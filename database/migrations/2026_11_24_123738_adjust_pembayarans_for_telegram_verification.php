<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->change();

            $table->date('tanggal_bayar')->nullable()->change();

            $table->dateTime('tanggal_verifikasi')->nullable()->after('tanggal_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn('tanggal_verifikasi');

            $table->unsignedBigInteger('id_user')->nullable(false)->change();

            $table->date('tanggal_bayar')->nullable(false)->change();
        });
    }
};
