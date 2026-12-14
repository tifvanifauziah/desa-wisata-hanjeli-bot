<?php

namespace App\Filament\Resources\Layanans\Tables;

use App\Models\JenisPihak;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LayanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('id_layanan')
                    ->label('ID')
                    ->rowIndex(),

                TextColumn::make('nama_layanan')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable(),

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
                    ->sortable(),

                TextColumn::make('satuanHarga.nama_satuan')
                    ->label('Satuan Harga')
                    ->placeholder('')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategoriLayanan.nama_kategori')
                    ->label('Kategori Layanan')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('pihakPenerima.nama_pihak')
                    ->label('Pihak Penerima')
                    ->searchable(),

                TextColumn::make('pihakPenerima.jenis_pihak')
                    ->label('Jenis Pihak')
                    ->formatStateUsing(function ($state) {

                        if (blank($state)) {
                            return '-';
                        }

                        if (! is_numeric($state)) {
                            return $state;
                        }

                        return JenisPihak::find($state)
                            ?->nama_jenis_pihak
                            ?? '-';
                    })
                    ->badge()
                    ->color('info'),

            ])

            ->recordActions([

                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                EditAction::make(),

                DeleteAction::make(),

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
