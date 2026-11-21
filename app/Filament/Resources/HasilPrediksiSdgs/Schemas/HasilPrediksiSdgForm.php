<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HasilPrediksiSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_indikator')
                    ->label('ID Indikator')
                    ->numeric()
                    ->required(),

                TextInput::make('periode')
                    ->label('Periode Prediksi')
                    ->placeholder('Contoh: 2026 atau Januari 2026')
                    ->required()
                    ->maxLength(255),

                TextInput::make('nilai_prediksi')
                    ->label('Nilai Prediksi')
                    ->numeric()
                    ->required(),

                DatePicker::make('tanggal_dibuat')
                    ->label('Tanggal Dibuat')
                    ->required(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}