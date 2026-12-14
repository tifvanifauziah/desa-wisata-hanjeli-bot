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
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PihakPenerimaResource extends Resource
{
    protected static ?string $model = PihakPenerima::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Pihak Penerima';

    protected static ?string $modelLabel = 'Pihak Penerima';

    protected static ?string $pluralModelLabel = 'Pihak Penerima';

    protected static string|UnitEnum|null $navigationGroup = 'Master Data Wisata';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nama_pihak';

    // Admin dan Petugas Keuangan boleh melihat daftar
    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
    }

    // Menu ditampilkan untuk kedua role
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
    }

    // Admin dan Petugas Keuangan boleh melihat detail
    public static function canView(Model $record): bool
    {
        return Auth::user()?->isAdmin()
            || Auth::user()?->isPetugasKeuangan();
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
        ];
    }
}
