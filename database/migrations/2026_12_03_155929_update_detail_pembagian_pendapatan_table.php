<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->string('nama_pihak_penerima')->nullable();
            $table->string('nama_layanan')->nullable();
        });

        DB::table('detail_pembagian_pendapatan')
            ->join(
                'pihak_penerima',
                'detail_pembagian_pendapatan.id_pihak_penerima',
                '=',
                'pihak_penerima.id_pihak_penerima'
            )
            ->update([
                'detail_pembagian_pendapatan.nama_pihak_penerima'
                    => DB::raw('pihak_penerima.nama_pihak'),
            ]);

        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->dropForeign(['id_pihak_penerima']);
            $table->dropColumn('id_pihak_penerima');
        });
    }

    public function down(): void
    {
        Schema::table('detail_pembagian_pendapatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pihak_penerima')->nullable();
        });
    }
};