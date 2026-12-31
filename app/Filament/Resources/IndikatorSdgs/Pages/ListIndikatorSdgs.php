<?php

namespace App\Filament\Resources\IndikatorSdgs\Pages;

use App\Filament\Resources\IndikatorSdgs\IndikatorSdgResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListIndikatorSdgs extends ListRecords
{
    protected static string $resource = IndikatorSdgResource::class;
    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
