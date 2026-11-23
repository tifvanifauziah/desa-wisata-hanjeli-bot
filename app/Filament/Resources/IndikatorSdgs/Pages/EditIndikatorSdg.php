<?php

namespace App\Filament\Resources\IndikatorSdgs\Pages;

use App\Filament\Resources\IndikatorSdgs\IndikatorSdgResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditIndikatorSdg extends EditRecord
{
    protected static string $resource = IndikatorSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
