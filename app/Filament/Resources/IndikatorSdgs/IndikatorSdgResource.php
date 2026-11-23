<?php
namespace App\Filament\Resources\IndikatorSdgs;

use App\Filament\Resources\IndikatorSdgs\Pages\CreateIndikatorSdg;
use App\Filament\Resources\IndikatorSdgs\Pages\EditIndikatorSdg;
use App\Filament\Resources\IndikatorSdgs\Pages\ListIndikatorSdgs;
use App\Filament\Resources\IndikatorSdgs\Schemas\IndikatorSdgForm;
use App\Filament\Resources\IndikatorSdgs\Tables\IndikatorSdgsTable;
use App\Models\IndikatorSdg;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IndikatorSdgResource extends Resource
{
    protected static ?string $model = IndikatorSdg::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_indikator';

    public static function form(Schema $schema): Schema
    {
        return IndikatorSdgForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IndikatorSdgsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIndikatorSdgs::route('/'),
            'create' => CreateIndikatorSdg::route('/create'),
            'edit' => EditIndikatorSdg::route('/{record}/edit'),
        ];
    }
}
