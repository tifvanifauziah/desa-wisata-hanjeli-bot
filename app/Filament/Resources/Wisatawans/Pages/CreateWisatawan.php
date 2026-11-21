<?php

namespace App\Filament\Resources\Wisatawans\Pages;

use App\Filament\Resources\Wisatawans\WisatawanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWisatawan extends CreateRecord
{
    protected static string $resource = WisatawanResource::class;

    protected function getCreateFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateFormAction()
            ->label('Simpan Wisatawan');
    }
}
