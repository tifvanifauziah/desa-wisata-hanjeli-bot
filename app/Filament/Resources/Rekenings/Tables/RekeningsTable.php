<?php

namespace App\Filament\Resources\Rekenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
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
                    ->label('No.')
                    ->rowIndex()
                    ->width('65px')
                    ->wrap(false),

                TextColumn::make('nama_bank')
                    ->label('Nama Bank')
                    ->searchable()
                    ->sortable()
                    ->width('130px')
                    ->wrap(false),

                TextColumn::make('nomor_rekening')
                    ->label('Nomor Rekening')
                    ->searchable()
                    ->width('170px')
                    ->wrap(false),

                TextColumn::make('atas_nama')
                    ->label('Atas Nama')
                    ->searchable()
                    ->width('160px')
                    ->wrap(false),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Tidak Aktif' => 'danger',
                        default => 'gray',
                    })
                    ->width('100px')
                    ->wrap(false),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->width('180px')
                    ->wrap(false),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status Rekening')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Tidak Aktif' => 'Tidak Aktif',
                    ]),
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                EditAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil Dihapus')
                            ->body('Data berhasil dihapus.')
                    ),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'rekening-table',
            ]);
    }
}
