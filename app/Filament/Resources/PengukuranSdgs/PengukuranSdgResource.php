<?php

namespace App\Filament\Resources\PengukuranSdgs;

use App\Filament\Resources\PengukuranSdgs\Pages\CreatePengukuranSdg;
use App\Filament\Resources\PengukuranSdgs\Pages\EditPengukuranSdg;
use App\Filament\Resources\PengukuranSdgs\Pages\ListPengukuranSdgs;
use App\Filament\Resources\PengukuranSdgs\Schemas\PengukuranSdgForm;
use App\Filament\Resources\PengukuranSdgs\Tables\PengukuranSdgsTable;
use App\Models\PengukuranSdg;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengukuranSdgResource extends Resource
{
    protected static ?string $model = PengukuranSdg::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PengukuranSdgForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengukuranSdgsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengukuranSdgs::route('/'),
            'create' => CreatePengukuranSdg::route('/create'),
            'edit' => EditPengukuranSdg::route('/{record}/edit'),
        ];
    }
}
