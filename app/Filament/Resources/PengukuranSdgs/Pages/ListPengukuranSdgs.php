<?php

namespace App\Filament\Resources\PengukuranSdgs\Pages;

use App\Filament\Resources\PengukuranSdgs\PengukuranSdgResource;
use App\Filament\Widgets\PengukuranSdgChart;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListPengukuranSdgs extends ListRecords
{
    protected static string $resource = PengukuranSdgResource::class;
    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PengukuranSdgChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }
}
