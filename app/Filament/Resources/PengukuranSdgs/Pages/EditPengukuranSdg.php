<?php

namespace App\Filament\Resources\PengukuranSdgs\Pages;

use App\Filament\Resources\PengukuranSdgs\PengukuranSdgResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPengukuranSdg extends EditRecord
{
    protected static string $resource = PengukuranSdgResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
