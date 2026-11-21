<?php

namespace App\Filament\Resources\Wisatawans;

use App\Filament\Resources\Wisatawans\Pages\CreateWisatawan;
use App\Filament\Resources\Wisatawans\Pages\EditWisatawan;
use App\Filament\Resources\Wisatawans\Pages\ListWisatawans;
use App\Filament\Resources\Wisatawans\Schemas\WisatawanForm;
use App\Filament\Resources\Wisatawans\Tables\WisatawansTable;
use App\Models\Wisatawan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WisatawanResource extends Resource
{
    protected static ?string $model = Wisatawan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return WisatawanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WisatawansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWisatawans::route('/'),
            'create' => CreateWisatawan::route('/create'),
            'edit' => EditWisatawan::route('/{record}/edit'),
        ];
    }
}
