<?php

namespace App\Filament\Resources\PihakPenerimas;

use App\Filament\Resources\PihakPenerimas\Pages\CreatePihakPenerima;
use App\Filament\Resources\PihakPenerimas\Pages\EditPihakPenerima;
use App\Filament\Resources\PihakPenerimas\Pages\ListPihakPenerimas;
use App\Filament\Resources\PihakPenerimas\Pages\ViewPihakPenerima;
use App\Filament\Resources\PihakPenerimas\Schemas\PihakPenerimaForm;
use App\Filament\Resources\PihakPenerimas\Schemas\PihakPenerimaInfolist;
use App\Filament\Resources\PihakPenerimas\Tables\PihakPenerimasTable;
use App\Models\PihakPenerima;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PihakPenerimaResource extends Resource
{
    protected static ?string $model = PihakPenerima::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Pihak Penerima';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Data';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'nama_pihak';

    public static function form(Schema $schema): Schema
    {
        return PihakPenerimaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PihakPenerimaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PihakPenerimasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPihakPenerimas::route('/'),
            'create' => CreatePihakPenerima::route('/create'),
            'view' => ViewPihakPenerima::route('/{record}'),
            'edit' => EditPihakPenerima::route('/{record}/edit'),
        ];
    }
}
