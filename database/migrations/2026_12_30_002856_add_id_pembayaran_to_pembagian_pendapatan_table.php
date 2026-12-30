<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Tidak menambahkan id_pembayaran.
        // Satu pembagian pendapatan merupakan rekap
        // dari banyak pembayaran dalam satu periode.
    }

    public function down(): void
    {
        // Tidak ada perubahan yang perlu dibatalkan.
    }
};