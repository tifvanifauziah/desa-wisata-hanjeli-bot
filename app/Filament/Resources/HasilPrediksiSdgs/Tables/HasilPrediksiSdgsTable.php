<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HasilPrediksiSdgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_prediksi')
                    ->label('ID Prediksi')
                    ->rowIndex(),
                TextColumn::make('nama_indikator')
                    ->label('Indikator SDGs')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nilai_prediksi')
                    ->label('Nilai Prediksi')
                    ->formatStateUsing(fn ($state) =>
                        number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('jumlah_periode')
                    ->label('Metode')
                    ->formatStateUsing(fn ($state) => 'MA ' . $state)
                    ->sortable(),
                TextColumn::make('tanggal_dibuat')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->keterangan)
                    ->wrap(),
            ])
            ->defaultSort('id_prediksi', 'desc');
    }
}
