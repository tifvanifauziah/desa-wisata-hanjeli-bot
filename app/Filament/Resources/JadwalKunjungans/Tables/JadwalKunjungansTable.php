<?php

namespace App\Filament\Resources\JadwalKunjungans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('Tanggal Kunjungan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tersedia' => 'success',
                        'penuh' => 'warning',
                        'ditutup' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'penuh' => 'Penuh',
                        'ditutup' => 'Ditutup',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
