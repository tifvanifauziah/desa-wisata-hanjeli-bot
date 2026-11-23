<?php

namespace App\Filament\Resources\PengukuranSdgs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PengukuranSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_indikator')
                    ->label('Indikator SDG')
                    ->relationship('indikator', 'nama_indikator')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('id_pemesanan')
                    ->label('Pemesanan')
                    ->relationship('pemesanan', 'id_pemesanan')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('periode')
                    ->label('Periode')
                    ->placeholder('Contoh: Januari 2026')
                    ->required(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3),

                TextInput::make('nilai')
                    ->label('Nilai')
                    ->numeric()
                    ->step(0.01)
                    ->required(),
            ]);
    }
}
