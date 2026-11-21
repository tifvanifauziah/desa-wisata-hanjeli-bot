<?php

namespace App\Filament\Resources\Wisatawans\Pages;

use App\Filament\Resources\Wisatawans\WisatawanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWisatawans extends ListRecords
{
    protected static string $resource = WisatawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Wisatawan'),
        ];
    }
}
