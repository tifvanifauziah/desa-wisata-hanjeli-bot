<?php

namespace App\Filament\Resources\PaketWisatas\Pages;

use App\Filament\Resources\PaketWisatas\PaketWisataResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaketWisatas extends ListRecords
{
    protected static string $resource = PaketWisataResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
