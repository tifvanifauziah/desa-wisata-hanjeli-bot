<?php

namespace App\Filament\Resources\PaketWisatas\Pages;

use App\Filament\Resources\PaketWisatas\PaketWisataResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaketWisata extends EditRecord
{
    protected static string $resource = PaketWisataResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
