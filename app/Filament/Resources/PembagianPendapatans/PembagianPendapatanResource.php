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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PembagianPendapatanResource extends Resource
{
    protected static ?string $model = PembagianPendapatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartPie;

    protected static string|UnitEnum|null $navigationGroup = 'Transaksi Wisata';

    protected static ?string $navigationLabel = 'Pembagian Pendapatan';

    protected static ?string $modelLabel = 'Pembagian Pendapatan';

    protected static ?string $pluralModelLabel = 'Pembagian Pendapatan';

    protected static ?int $navigationSort = 3;

    // Admin dan Petugas Keuangan boleh mengakses menu
    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
    }

    // Admin dan Petugas Keuangan boleh menambahkan data
    public static function canCreate(): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
    }

    // Admin dan Petugas Keuangan boleh mengedit data
    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
    }

    // Hanya Admin yang boleh menghapus data
    public static function canDelete(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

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
        ];
    }
}
