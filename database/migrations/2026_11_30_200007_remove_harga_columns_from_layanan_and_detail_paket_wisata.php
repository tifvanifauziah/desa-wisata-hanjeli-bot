<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('layanan', 'harga')) {
            Schema::table('layanan', function (Blueprint $table) {
                $table->dropColumn('harga');
            });
        }

        if (Schema::hasColumn('detail_paket_wisata', 'harga')) {
            Schema::table('detail_paket_wisata', function (Blueprint $table) {
                $table->dropColumn('harga');
            });
        }

        if (Schema::hasColumn('detail_paket_wisata', 'subtotal')) {
            Schema::table('detail_paket_wisata', function (Blueprint $table) {
                $table->dropColumn('subtotal');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('layanan', 'harga')) {
            Schema::table('layanan', function (Blueprint $table) {
                $table->decimal('harga', 15, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('detail_paket_wisata', 'harga')) {
            Schema::table('detail_paket_wisata', function (Blueprint $table) {
                $table->decimal('harga', 15, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('detail_paket_wisata', 'subtotal')) {
            Schema::table('detail_paket_wisata', function (Blueprint $table) {
                $table->decimal('subtotal', 15, 2)->default(0);
            });
        }
    }
};
