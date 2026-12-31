<?php

namespace App\Filament\Resources\JadwalKunjungans\Tables;

use App\Models\Pemesanan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class JadwalKunjungansTable
{

    private static function hitungTerisi($record): int
    {
        return (int) Pemesanan::query()
            ->where('status_pemesanan', '!=', 'Dibatalkan')
            ->where(function ($query) use ($record) {
                $query->where('id_jadwal', $record->id_jadwal)
                    ->orWhereHas('jadwals', function ($subQuery) use ($record) {
                        $subQuery->where(
                            'jadwal_kunjungan.id_jadwal',
                            $record->id_jadwal
                        );
                    });
            })
            ->sum('jumlah_wisatawan');
    }

    private static function hitungSisaKuota($record): int
    {
        $terisi = self::hitungTerisi($record);

        return max(0, (int) $record->kuota - $terisi);
    }

    private static function getStatusJadwal($record): string
    {
        if ($record->status_jadwal === 'Ditutup') {
            return 'Ditutup';
        }

        $terisi = self::hitungTerisi($record);

        if ($terisi >= (int) $record->kuota) {
            return 'Penuh';
        }

        return 'Tersedia';
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_jadwal')
                    ->label('No.')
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
                        self::hitungTerisi($record)
                    )
                    ->suffix(' Orang'),

                TextColumn::make('sisa_kuota')
                    ->label('Sisa Kuota')
                    ->getStateUsing(fn ($record) =>
                        self::hitungSisaKuota($record)
                    )
                    ->suffix(' Orang')
                    ->color(fn ($state) => (int) $state === 0
                        ? 'danger'
                        : 'success'),

                TextColumn::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->badge()
                    ->getStateUsing(fn ($record) =>
                        self::getStatusJadwal($record)
                    )
                    ->color(fn (string $state): string => match ($state) {
                        'Tersedia' => 'success',
                        'Penuh' => 'warning',
                        'Ditutup' => 'danger',
                        default => 'gray',
                    }),

            ])
            ->filters([

                SelectFilter::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Penuh' => 'Penuh',
                        'Ditutup' => 'Ditutup',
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
                'class' => 'jadwal-kunjungan-table',
            ]);
    }
}
