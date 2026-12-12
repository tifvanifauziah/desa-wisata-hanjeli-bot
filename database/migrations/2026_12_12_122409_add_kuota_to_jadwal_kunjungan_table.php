<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->unsignedInteger('kuota')
                ->default(159)
                ->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kunjungan', function (Blueprint $table) {
            $table->dropColumn('kuota');
        });
    }
};
