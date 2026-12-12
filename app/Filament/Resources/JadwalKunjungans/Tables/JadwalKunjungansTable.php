<?php

namespace App\Filament\Resources\JadwalKunjungans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class JadwalKunjungansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_jadwal')
                    ->label('ID Jadwal')
                    ->rowIndex(),

                TextColumn::make('tanggal')
                    ->label('Tanggal Kunjungan')
                    ->date('d M Y')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kuota')
                    ->label('Kuota')
                    ->suffix(' Orang')
                    ->sortable(),

                TextColumn::make('jumlah_terisi')
                    ->label('Terisi')
                    ->getStateUsing(fn ($record) =>
                        $record->pemesanans()->sum('jumlah_wisatawan')
                    )
                    ->suffix(' Orang'),

                TextColumn::make('sisa_kuota')
                    ->label('Sisa Kuota')
                    ->getStateUsing(function ($record) {
                        $terisi = (int) $record->pemesanans()
                            ->sum('jumlah_wisatawan');

                        return max(0, (int) $record->kuota - $terisi);
                    })
                    ->suffix(' Orang')
                    ->color(fn ($state) => (int) $state === 0
                        ? 'danger'
                        : 'success'),

                TextColumn::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        if ($record->status_jadwal === 'Tersedia') {
                            return 'Tersedia';
                        }

                        $terisi = (int) $record->pemesanans()
                            ->sum('jumlah_wisatawan');

                        if ($terisi >= (int) $record->kuota) {
                            return 'Penuh';
                        }

                        return 'Tersedia';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Tersedia' => 'success',
                        'Penuh' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Penuh' => 'Penuh',
                    ]),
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
                'class' => 'jadwal-kunjungan-table',
            ]);
    }
}
