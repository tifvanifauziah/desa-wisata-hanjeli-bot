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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PaketWisataResource extends Resource
{
    protected static ?string $model = PaketWisata::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Paket Wisata';

    protected static ?string $modelLabel = 'Paket Wisata';

    protected static ?string $pluralModelLabel = 'Paket Wisata';

    protected static ?string $recordTitleAttribute = 'nama_paket';

    protected static ?int $navigationSort = 3;

    // Hanya Admin yang boleh melihat daftar Paket Wisata
    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Sembunyikan menu dari Petugas Keuangan
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh menambahkan
    public static function canCreate(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh mengedit
    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh menghapus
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
        ];
    }
}
