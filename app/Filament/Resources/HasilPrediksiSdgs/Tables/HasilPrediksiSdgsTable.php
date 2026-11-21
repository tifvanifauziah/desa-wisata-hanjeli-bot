<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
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
                    ->sortable(),

                TextColumn::make('id_indikator')
                    ->label('ID Indikator')
                    ->sortable(),

                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nilai_prediksi')
                    ->label('Nilai Prediksi')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('tanggal_dibuat')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->keterangan),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
