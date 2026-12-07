<?php

namespace App\Filament\Resources\PengukuranSdgs\Pages;

use App\Filament\Resources\PengukuranSdgs\PengukuranSdgResource;
use App\Models\PengukuranSdg;
use App\Services\PengukuranSdgService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePengukuranSdg extends CreateRecord
{
    protected static string $resource = PengukuranSdgResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $hasil = app(PengukuranSdgService::class)->hitung(
            (int) $data['id_indikator'],
            $data['jenis_periode'],
            (int) $data['tahun'],
            isset($data['bulan']) && $data['bulan'] !== ''
                ? (int) $data['bulan']
                : null
        );

        return PengukuranSdg::create([
            'id_indikator' => $hasil['id_indikator'],
            'jenis_periode' => $hasil['jenis_periode'],
            'bulan' => $hasil['bulan'],
            'tahun' => $hasil['tahun'],
            'nilai' => $hasil['nilai'],
            'keterangan' => $hasil['keterangan'],
        ]);
    }
}
