<?php

namespace App\Filament\Resources\PengukuranSdgs;

use App\Filament\Resources\PengukuranSdgs\Pages\CreatePengukuranSdg;
use App\Filament\Resources\PengukuranSdgs\Pages\EditPengukuranSdg;
use App\Filament\Resources\PengukuranSdgs\Pages\ListPengukuranSdgs;
use App\Filament\Resources\PengukuranSdgs\Schemas\PengukuranSdgForm;
use App\Filament\Resources\PengukuranSdgs\Tables\PengukuranSdgsTable;
use App\Models\PengukuranSdg;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PengukuranSdgResource extends Resource
{
    protected static ?string $model = PengukuranSdg::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup =
        'Monitoring dan Evaluasi SDGs';

    protected static ?string $navigationLabel = 'Pengukuran SDGs';

    protected static ?int $navigationSort = 1;

    /**
     * Hanya Admin yang dapat melihat daftar pengukuran.
     */
    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Menampilkan menu hanya untuk Admin.
     */
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Hanya Admin yang dapat membuat pengukuran.
     */
    public static function canCreate(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Hanya Admin yang dapat melihat detail pengukuran.
     */
    public static function canView(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Hanya Admin yang dapat mengedit pengukuran.
     */
    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Hanya Admin yang dapat menghapus pengukuran.
     */
    public static function canDelete(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    /**
     * Konfigurasi form.
     */
    public static function form(Schema $schema): Schema
    {
        return PengukuranSdgForm::configure($schema);
    }

    /**
     * Konfigurasi tabel.
     */
    public static function table(Table $table): Table
    {
        return PengukuranSdgsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Halaman yang tersedia.
     */
    public static function getPages(): array
    {
        return [
            'index' => ListPengukuranSdgs::route('/'),
            'create' => CreatePengukuranSdg::route('/create'),
        ];
    }
}
