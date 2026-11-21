<?php

namespace App\Filament\Resources\PihakPenerimas\Pages;

use App\Filament\Resources\PihakPenerimas\PihakPenerimaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPihakPenerimas extends ListRecords
{
    protected static string $resource = PihakPenerimaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
