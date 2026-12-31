<?php

namespace App\Filament\Resources\JadwalKunjungans\Pages;

use App\Filament\Resources\JadwalKunjungans\JadwalKunjunganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListJadwalKunjungans extends ListRecords
{
    protected static string $resource = JadwalKunjunganResource::class;

    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
