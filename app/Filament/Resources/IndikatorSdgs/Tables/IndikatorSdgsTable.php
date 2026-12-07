<?php

namespace App\Filament\Resources\IndikatorSdgs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IndikatorSdgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_indikator')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nama_indikator')
                    ->label('Nama Indikator')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->searchable(),

                TextColumn::make('kategoriSdg.nama_kategori')
                    ->label('Pilar SDGs')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tujuan_sdg')
                    ->label('Tujuan SDGs')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('satuanSdg.nama_satuan')
                    ->label('Satuan')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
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

            // CLASS KHUSUS TABEL INDIKATOR SDGS
            ->extraAttributes([
                'class' => 'indikator-sdgs-table',
            ]);
    }
}
