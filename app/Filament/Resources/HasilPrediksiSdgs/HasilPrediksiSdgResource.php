<?php

namespace App\Filament\Resources\HasilPrediksiSdgs;

use App\Filament\Resources\HasilPrediksiSdgs\Pages\ListHasilPrediksiSdgs;
use App\Filament\Resources\HasilPrediksiSdgs\Tables\HasilPrediksiSdgsTable;
use App\Models\HasilPrediksiSdg;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class HasilPrediksiSdgResource extends Resource
{
    protected static ?string $model = HasilPrediksiSdg::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;
    protected static ?string $navigationLabel = 'Hasil Prediksi SDGs';
    protected static string|UnitEnum|null $navigationGroup = 'Monitoring dan Evaluasi SDGs';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canView(Model $record): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return HasilPrediksiSdgsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilPrediksiSdgs::route('/'),
        ];
    }
}
