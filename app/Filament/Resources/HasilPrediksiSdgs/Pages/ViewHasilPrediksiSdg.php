<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Pages;

use App\Filament\Resources\HasilPrediksiSdgs\HasilPrediksiSdgResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHasilPrediksiSdg extends ViewRecord
{
    protected static string $resource = HasilPrediksiSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
