<?php

namespace App\Filament\Resources\PembagianPendapatans\Pages;

use App\Filament\Resources\PembagianPendapatans\PembagianPendapatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPembagianPendapatan extends EditRecord
{
    protected static string $resource = PembagianPendapatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn () => Auth::user()?->isAdmin() ?? false),
        ];
    }
}
