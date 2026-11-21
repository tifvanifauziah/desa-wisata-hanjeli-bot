<?php

namespace App\Filament\Resources\PembagianPendapatans;

use App\Filament\Resources\PembagianPendapatans\Pages\CreatePembagianPendapatan;
use App\Filament\Resources\PembagianPendapatans\Pages\EditPembagianPendapatan;
use App\Filament\Resources\PembagianPendapatans\Pages\ListPembagianPendapatans;
use App\Filament\Resources\PembagianPendapatans\Schemas\PembagianPendapatanForm;
use App\Filament\Resources\PembagianPendapatans\Tables\PembagianPendapatansTable;
use App\Models\PembagianPendapatan;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PembagianPendapatanResource extends Resource
{
    protected static ?string $model = PembagianPendapatan::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup =
        'Transaksi';

    protected static ?string $navigationLabel =
        'Pembagian Pendapatan';

    protected static ?string $modelLabel =
        'Pembagian Pendapatan';

    protected static ?string $pluralModelLabel =
        'Pembagian Pendapatan';

    protected static ?string $recordTitleAttribute =
        'id_pembagian';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return PembagianPendapatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PembagianPendapatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPembagianPendapatans::route('/'),
            'create' => CreatePembagianPendapatan::route('/create'),
            'edit' => EditPembagianPendapatan::route('/{record}/edit'),
        ];
    }
}
