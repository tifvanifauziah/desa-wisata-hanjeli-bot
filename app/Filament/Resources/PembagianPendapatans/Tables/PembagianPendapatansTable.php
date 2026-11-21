<?php

namespace App\Filament\Resources\PembagianPendapatans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PembagianPendapatansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_pembagian')
                    ->label('ID Pembagian')
                    ->sortable(),

                TextColumn::make('id_pembayaran')
                    ->label('ID Pembayaran')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Petugas')
                    ->searchable(),

                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_pendapatan')
                    ->label('Total Pendapatan')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('tanggal_perhitungan')
                    ->label('Tanggal Perhitungan')
                    ->date('d/m/Y')
                    ->sortable(),

            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
