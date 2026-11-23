<?php

namespace App\Filament\Resources\PengukuranSdgs\Pages;

use App\Filament\Resources\PengukuranSdgs\PengukuranSdgResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengukuranSdgs extends ListRecords
{
    protected static string $resource = PengukuranSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
