<?php

namespace App\Filament\Resources\PaketWisatas;

use App\Filament\Resources\PaketWisatas\Pages\CreatePaketWisata;
use App\Filament\Resources\PaketWisatas\Pages\EditPaketWisata;
use App\Filament\Resources\PaketWisatas\Pages\ListPaketWisatas;
use App\Filament\Resources\PaketWisatas\Schemas\PaketWisataForm;
use App\Filament\Resources\PaketWisatas\Tables\PaketWisatasTable;
use App\Models\PaketWisata;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaketWisataResource extends Resource
{
    protected static ?string $model = PaketWisata::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup =
        'Master Data';

    protected static ?string $navigationLabel = 'Paket Wisata';

    protected static ?string $modelLabel = 'Paket Wisata';

    protected static ?string $pluralModelLabel = 'Paket Wisata';

    protected static ?string $recordTitleAttribute = 'nama_paket';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return PaketWisataForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketWisatasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaketWisatas::route('/'),
            'create' => CreatePaketWisata::route('/create'),
            'edit' => EditPaketWisata::route('/{record}/edit'),
        ];
    }
}
