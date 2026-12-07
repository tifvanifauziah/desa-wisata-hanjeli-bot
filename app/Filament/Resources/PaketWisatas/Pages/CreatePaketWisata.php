<?php

namespace App\Filament\Resources\PaketWisatas\Pages;

use App\Filament\Resources\PaketWisatas\PaketWisataResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreatePaketWisata extends CreateRecord
{
    protected static string $resource = PaketWisataResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Ambil data layanan dari Repeater
        $kategoriLayanan = $data['layanan_per_kategori'] ?? [];

        // Gabungkan seluruh layanan yang dipilih
        $layananIds = collect($kategoriLayanan)
            ->flatMap(fn ($item) => $item['layanan_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        // Hapus field Repeater dari data utama
        unset($data['layanan_per_kategori']);

        return DB::transaction(function () use ($data, $layananIds) {

            // Simpan data utama paket wisata
            $paket = static::getModel()::create($data);

            // Simpan layanan ke detail_paket_wisata
            foreach ($layananIds as $layananId) {
                $paket->detailPaketWisata()->create([
                    'id_layanan' => $layananId,
                ]);
            }

            return $paket;
        });
    }

    // Setelah Create berhasil, kembali ke daftar Paket Wisata
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
