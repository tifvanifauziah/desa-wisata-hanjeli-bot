<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom ini sudah dipakai di kode, tetapi belum pernah dibuat
     * lewat migration. Dicek dulu karena bisa saja sudah ditambahkan manual.
     */
    private array $kolom = [
        'pemesanans' => ['sumber_pemesanan' => 'string'],
        'hasil_prediksi_sdg' => [
            'nama_indikator' => 'string',
            'jumlah_periode' => 'unsignedInteger',
        ],
    ];

    public function up(): void
    {
        foreach ($this->kolom as $tabel => $daftarKolom) {
            foreach ($daftarKolom as $nama => $tipe) {
                if (Schema::hasColumn($tabel, $nama)) {
                    continue;
                }

                Schema::table($tabel, function (Blueprint $table) use ($nama, $tipe) {
                    $table->{$tipe}($nama)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->kolom as $tabel => $daftarKolom) {
            Schema::table($tabel, function (Blueprint $table) use ($daftarKolom) {
                $table->dropColumn(array_keys($daftarKolom));
            });
        }
    }
};
