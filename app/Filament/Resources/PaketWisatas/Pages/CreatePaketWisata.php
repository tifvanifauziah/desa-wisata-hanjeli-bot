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
        $kategoriLayanan = $data['layanan_per_kategori'] ?? [];
        $layananIds = collect($kategoriLayanan)
            ->flatMap(fn ($item) => $item['layanan_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        unset($data['layanan_per_kategori']);

        return DB::transaction(function () use ($data, $layananIds) {

            $paket = static::getModel()::create($data);

            foreach ($layananIds as $layananId) {
                $paket->detailPaketWisata()->create([
                    'id_layanan' => $layananId,
                ]);
            }

            return $paket;
        });
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
