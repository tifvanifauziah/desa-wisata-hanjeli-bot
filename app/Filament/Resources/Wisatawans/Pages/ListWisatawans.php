<?php

namespace App\Filament\Resources\Wisatawans\Pages;

use App\Filament\Resources\Wisatawans\WisatawanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListWisatawans extends ListRecords
{
    protected static string $resource = WisatawanResource::class;
    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Wisatawan'),
        ];
    }
}
