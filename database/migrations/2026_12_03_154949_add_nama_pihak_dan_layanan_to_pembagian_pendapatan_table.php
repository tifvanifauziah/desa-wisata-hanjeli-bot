<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->string('nama_pihak_penerima')->after('id_user');
            $table->string('nama_layanan')->after('nama_pihak_penerima');
        });
    }

    public function down(): void
    {
        Schema::table('pembagian_pendapatan', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pihak_penerima',
                'nama_layanan',
            ]);
        });
    }
};