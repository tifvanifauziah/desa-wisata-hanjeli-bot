<?php
namespace App\Filament\Resources\Layanans\Schemas;

use App\Models\PihakPenerima;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LayananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_layanan')
                    ->label('Nama Layanan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('harga')
                    ->label('Harga Layanan')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                Select::make('id_pihak_penerima')
                    ->label('Pihak Penerima')
                    ->options(
                        PihakPenerima::query()
                            ->pluck('nama_pihak', 'id_pihak_penerima')
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
