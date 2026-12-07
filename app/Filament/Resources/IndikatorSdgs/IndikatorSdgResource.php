<?php

namespace App\Filament\Resources\IndikatorSdgs;

use App\Filament\Resources\IndikatorSdgs\Pages\CreateIndikatorSdg;
use App\Filament\Resources\IndikatorSdgs\Pages\EditIndikatorSdg;
use App\Filament\Resources\IndikatorSdgs\Pages\ListIndikatorSdgs;
use App\Filament\Resources\IndikatorSdgs\Schemas\IndikatorSdgForm;
use App\Filament\Resources\IndikatorSdgs\Tables\IndikatorSdgsTable;
use App\Models\IndikatorSdg;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class IndikatorSdgResource extends Resource
{
    protected static ?string $model = IndikatorSdg::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Indikator SDGs';

    protected static ?int $navigationSort = 5;

    // Hanya Admin yang boleh melihat daftar indikator
    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Sembunyikan menu dari Petugas Keuangan
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh menambahkan indikator
    public static function canCreate(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh melihat detail indikator
    public static function canView(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh mengedit indikator
    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    // Hanya Admin yang boleh menghapus indikator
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
        ];
    }
}
