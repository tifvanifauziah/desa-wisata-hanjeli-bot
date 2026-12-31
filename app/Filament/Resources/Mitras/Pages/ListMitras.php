<?php

namespace App\Filament\Resources\Mitras\Pages;

use App\Filament\Resources\Mitras\MitraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListMitras extends ListRecords
{
    protected static string $resource = MitraResource::class;
    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
