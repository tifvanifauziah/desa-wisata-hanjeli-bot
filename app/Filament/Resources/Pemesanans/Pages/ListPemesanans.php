<?php

namespace App\Filament\Resources\Pemesanans\Pages;

use App\Filament\Resources\Pemesanans\PemesananResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListPemesanans extends ListRecords
{
    protected static string $resource = PemesananResource::class;

    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;   

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
