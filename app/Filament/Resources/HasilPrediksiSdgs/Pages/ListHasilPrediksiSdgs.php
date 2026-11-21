<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Pages;

use App\Filament\Resources\HasilPrediksiSdgs\HasilPrediksiSdgResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHasilPrediksiSdgs extends ListRecords
{
    protected static string $resource = HasilPrediksiSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
