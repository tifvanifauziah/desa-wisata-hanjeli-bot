<?php

namespace App\Filament\Resources\HasilPrediksiSdgs;

use App\Filament\Resources\HasilPrediksiSdgs\Pages\CreateHasilPrediksiSdg;
use App\Filament\Resources\HasilPrediksiSdgs\Pages\EditHasilPrediksiSdg;
use App\Filament\Resources\HasilPrediksiSdgs\Pages\ListHasilPrediksiSdgs;
use App\Filament\Resources\HasilPrediksiSdgs\Pages\ViewHasilPrediksiSdg;
use App\Filament\Resources\HasilPrediksiSdgs\Schemas\HasilPrediksiSdgForm;
use App\Filament\Resources\HasilPrediksiSdgs\Schemas\HasilPrediksiSdgInfolist;
use App\Filament\Resources\HasilPrediksiSdgs\Tables\HasilPrediksiSdgsTable;
use App\Models\HasilPrediksiSdg;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HasilPrediksiSdgResource extends Resource
{
    protected static ?string $model = HasilPrediksiSdg::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Hasil Prediksi SDG';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'id_prediksi';

    public static function form(Schema $schema): Schema
    {
        return HasilPrediksiSdgForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HasilPrediksiSdgInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HasilPrediksiSdgsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilPrediksiSdgs::route('/'),
            'create' => CreateHasilPrediksiSdg::route('/create'),
            'view' => ViewHasilPrediksiSdg::route('/{record}'),
            'edit' => EditHasilPrediksiSdg::route('/{record}/edit'),
        ];
    }
}
