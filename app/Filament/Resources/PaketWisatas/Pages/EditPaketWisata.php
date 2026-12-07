<?php

namespace App\Filament\Resources\PaketWisatas\Pages;

use App\Filament\Resources\PaketWisatas\PaketWisataResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditPaketWisata extends EditRecord
{
    protected static string $resource = PaketWisataResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ambil layanan yang sudah terhubung dengan paket
        $details = DB::table('detail_paket_wisata')
            ->join(
                'layanan',
                'detail_paket_wisata.id_layanan',
                '=',
                'layanan.id_layanan'
            )
            ->where(
                'detail_paket_wisata.id_paket_wisata',
                $this->record->getKey()
            )
            ->select(
                'layanan.id_kategori_layanan',
                'detail_paket_wisata.id_layanan'
            )
            ->get();

        // Kelompokkan layanan berdasarkan kategori
        $data['layanan_per_kategori'] = $details
            ->groupBy('id_kategori_layanan')
            ->map(function ($items, $kategoriId) {
                return [
                    'id_kategori_layanan' => (string) $kategoriId,
                    'layanan_ids' => $items
                        ->pluck('id_layanan')
                        ->map(fn ($id) => (string) $id)
                        ->all(),
                ];
            })
            ->values()
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        // Ambil layanan dari Repeater
        $kategoriLayanan = $data['layanan_per_kategori'] ?? [];

        // Gabungkan seluruh layanan yang dipilih
        $selectedIds = collect($kategoriLayanan)
            ->flatMap(fn ($item) => $item['layanan_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        // Hapus field Repeater dari data utama
        unset($data['layanan_per_kategori']);

        return DB::transaction(function () use (
            $record,
            $data,
            $selectedIds
        ) {
            // Update data paket
            $record->update($data);

            // Hapus detail lama
            $record->detailPaketWisata()->delete();

            // Simpan seluruh layanan yang dipilih
            foreach ($selectedIds as $layananId) {
                $record->detailPaketWisata()->create([
                    'id_layanan' => $layananId,
                ]);
            }

            return $record;
        });
    }
}
