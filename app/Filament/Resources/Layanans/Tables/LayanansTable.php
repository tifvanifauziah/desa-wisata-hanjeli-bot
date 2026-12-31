<?php

namespace App\Filament\Resources\Layanans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LayanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_layanan')
                    ->label('No.')
                    ->rowIndex()
                    ->width('65px')
                    ->alignCenter()
                    ->wrap(false),

                TextColumn::make('nama_layanan')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable()
                    ->width('240px')
                    ->wrap(),

                TextColumn::make('harga')
                    ->label('Harga')
                    ->formatStateUsing(function ($state) {

                        if (blank($state)) {
                            return '';
                        }

                        return 'Rp ' . number_format(
                            (float) $state,
                            0,
                            ',',
                            '.'
                        );
                    })
                    ->sortable()
                    ->width('140px')
                    ->wrap(false),

                TextColumn::make('satuanHarga.nama_satuan')
                    ->label('Satuan Harga')
                    ->placeholder('')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->sortable()
                    ->width('140px')
                    ->wrap(false),

                TextColumn::make('kategoriLayanan.nama_kategori')
                    ->label('Kategori Layanan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->width('180px')
                    ->wrap(false),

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
                'class' => 'layanan-table',
            ]);
    }
}
