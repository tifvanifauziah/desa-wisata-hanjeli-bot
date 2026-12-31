<?php

namespace App\Filament\Resources\PihakPenerimas\Pages;

use App\Filament\Resources\PihakPenerimas\PihakPenerimaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListPihakPenerimas extends ListRecords
{
    protected static string $resource = PihakPenerimaResource::class;

    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;   

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
