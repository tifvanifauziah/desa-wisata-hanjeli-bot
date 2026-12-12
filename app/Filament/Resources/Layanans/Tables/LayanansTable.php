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

                // ID LAYANAN
                TextColumn::make('id_layanan')
                    ->label('ID')
                    ->rowIndex(),

                // NAMA LAYANAN
                TextColumn::make('nama_layanan')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable(),

                // HARGA LAYANAN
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

                // SATUAN HARGA
                TextColumn::make('satuanHarga.nama_satuan')
                    ->label('Satuan Harga')
                    ->placeholder('')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->sortable(),

                // KATEGORI LAYANAN
                TextColumn::make('kategoriLayanan.nama_kategori')
                    ->label('Kategori Layanan')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                // PIHAK PENERIMA
                TextColumn::make('pihakPenerima.nama_pihak')
                    ->label('Pihak Penerima')
                    ->searchable(),

                // JENIS PIHAK
                TextColumn::make('pihakPenerima.jenis_pihak')
                    ->label('Jenis Pihak')
                    ->formatStateUsing(function ($state) {

                        if (blank($state)) {
                            return '-';
                        }

                        // DATA LAMA: NAMA JENIS PIHAK
                        if (! is_numeric($state)) {
                            return $state;
                        }

                        // DATA BARU: ID JENIS PIHAK
                        return JenisPihak::find($state)
                            ?->nama_jenis_pihak
                            ?? '-';
                    })
                    ->badge()
                    ->color('info'),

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

            // CLASS KHUSUS TABEL LAYANAN
            ->extraAttributes([
                'class' => 'layanan-table',
            ]);
    }
}
