<?php

namespace App\Filament\Resources\PihakPenerimas\Pages;

use App\Filament\Resources\PihakPenerimas\PihakPenerimaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPihakPenerima extends EditRecord
{
    protected static string $resource = PihakPenerimaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
