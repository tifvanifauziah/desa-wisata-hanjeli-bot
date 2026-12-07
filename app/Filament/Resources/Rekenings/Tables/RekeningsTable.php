<?php

namespace App\Filament\Resources\Rekenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RekeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_rekening')
                    ->label('ID Rekening')
                    ->sortable(),

                TextColumn::make('nama_bank')
                    ->label('Nama Bank')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nomor_rekening')
                    ->label('Nomor Rekening')
                    ->searchable(),

                TextColumn::make('atas_nama')
                    ->label('Atas Nama')
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Tidak Aktif' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])

            // FILTER STATUS REKENING
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Rekening')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Tidak Aktif' => 'Tidak Aktif',
                    ]),
            ])

            // AKSI PER DATA
            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                EditAction::make(),

                DeleteAction::make(),
            ])

            // AKSI DATA TERPILIH
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            // PAGINATION
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            // CLASS KHUSUS TABEL REKENING
            ->extraAttributes([
                'class' => 'rekening-table',
            ]);
    }
}
