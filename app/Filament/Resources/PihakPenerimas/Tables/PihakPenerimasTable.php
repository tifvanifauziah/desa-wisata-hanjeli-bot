<?php

namespace App\Filament\Resources\PihakPenerimas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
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
                    ->rowIndex(),

                TextColumn::make('nama_pihak')
                    ->label('Nama Pihak Penerima')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_pihak')
                    ->label('Jenis Pihak')
                    ->formatStateUsing(function ($state) {
                        if (is_numeric($state)) {
                            return \App\Models\JenisPihak::find($state)?->nama_jenis_pihak
                                ?? 'Jenis pihak tidak ditemukan';
                        }

                        return $state;
                    })
                    ->badge()
                    ->color('info')
                    ->searchable(),
            ])

            ->filters([
                //
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Detail Pihak Penerima')
                    ->modalWidth('2xl')
                    ->modalCancelActionLabel('Tutup'),

                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Delete'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            // PAGINATION
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            // CLASS KHUSUS CSS TABEL PIHAK PENERIMA
            ->extraAttributes([
                'class' => 'pihak-penerima-table',
            ]);
    }
}
