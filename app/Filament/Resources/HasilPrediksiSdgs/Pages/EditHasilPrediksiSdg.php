<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Pages;

use App\Filament\Resources\HasilPrediksiSdgs\HasilPrediksiSdgResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditHasilPrediksiSdg extends EditRecord
{
    protected static string $resource = HasilPrediksiSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
