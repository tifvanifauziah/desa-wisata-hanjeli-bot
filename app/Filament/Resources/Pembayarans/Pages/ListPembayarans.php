<?php

namespace App\Filament\Resources\Pembayarans\Pages;

use App\Filament\Resources\Pembayarans\PembayaranResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Auth;

class ListPembayarans extends ListRecords
{
    protected static string $resource = PembayaranResource::class;

    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;   

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(
                    fn () => Auth::user()?->isAdmin() ?? false
                ),
        ];
    }
}
