<?php

namespace App\Filament\Resources\PihakPenerimas\Pages;

use App\Filament\Resources\PihakPenerimas\PihakPenerimaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPihakPenerima extends ViewRecord
{
    protected static string $resource = PihakPenerimaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
