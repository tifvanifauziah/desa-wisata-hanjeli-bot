<?php

namespace App\Filament\Resources\PihakPenerimas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PihakPenerimasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_pihak_penerima')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('nama_pihak')
                    ->label('Nama Pihak Penerima')
                    ->wrap()
                    ->extraAttributes([
                        'style' => 'max-width: 300px; overflow-wrap: anywhere; white-space: normal;',
                    ])
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenisPihak.nama_jenis_pihak')
                    ->label('Jenis Pihak')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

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
                    ->label('Edit')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make()
                    ->label('Delete')
                        ->successNotificationTitle('Berhasil Dihapus')
                        ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Berhasil Dihapus')
                        ->body('Data berhasil dihapus.')),

            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'pihak-penerima-table',
            ]);
    }
}
