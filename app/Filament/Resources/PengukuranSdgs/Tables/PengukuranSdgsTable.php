<?php

namespace App\Filament\Resources\PengukuranSdgs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PengukuranSdgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pengukuran')
                    ->label('ID Pengukuran')
                    ->sortable(),

                TextColumn::make('indikator.nama_indikator')
                    ->label('Indikator SDG')
                    ->searchable(),

                TextColumn::make('id_pemesanan')
                    ->label('ID Pemesanan')
                    ->sortable(),

                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50),

                TextColumn::make('nilai')
                    ->label('Nilai')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
