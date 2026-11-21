<?php

namespace App\Filament\Resources\PihakPenerimas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PihakPenerimasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pihak_penerima')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nama_pihak')
                    ->label('Nama Pihak Penerima')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_pihak')
                    ->label('Jenis Pihak')
                    ->badge()
                    ->color('info'),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->keterangan),
            ])
            ->filters([
                //
            ])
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
