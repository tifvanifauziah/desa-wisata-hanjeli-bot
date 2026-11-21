<?php

namespace App\Filament\Resources\Wisatawans\Pages;

use App\Filament\Resources\Wisatawans\WisatawanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWisatawan extends EditRecord
{
    protected static string $resource = WisatawanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Hapus Wisatawan'),
        ];
    }
}
