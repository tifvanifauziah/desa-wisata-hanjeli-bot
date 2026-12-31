<?php

namespace App\Filament\Resources\Mitras\Tables;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MitrasTable
{
    private static function formatTanggal($tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('d F Y');
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_mitra')
                    ->label('No.')
                    ->rowIndex()
                    ->width('65px')
                    ->wrap(false),

                TextColumn::make('nama_mitra')
                    ->label('Nama Mitra')
                    ->searchable()
                    ->sortable()
                    ->width('170px')
                    ->wrap(false),

                TextColumn::make('jenisMitra.nama_jenis_mitra')
                    ->label('Jenis Mitra')
                    ->searchable()
                    ->sortable()
                    ->width('150px')
                    ->wrap(false),

                TextColumn::make('periode_mulai')
                    ->label('Periode Mulai')
                    ->formatStateUsing(
                        fn ($state) => self::formatTanggal($state)
                    )
                    ->sortable()
                    ->width('160px')
                    ->wrap(false),

                TextColumn::make('periode_selesai')
                    ->label('Periode Selesai')
                    ->formatStateUsing(
                        fn ($state) => $state
                            ? self::formatTanggal($state)
                            : 'Belum ditentukan'
                    )
                    ->sortable()
                    ->width('170px')
                    ->wrap(false),

                TextColumn::make('status_kerja_sama')
                    ->label('Status Kerja Sama')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Tidak Aktif' => 'warning',
                        'Berakhir' => 'danger',
                        default => 'gray',
                    })
                    ->width('140px')
                    ->wrap(false),

            ])

            ->filters([

                SelectFilter::make('status_kerja_sama')
                    ->label('Status Kerja Sama')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Tidak Aktif' => 'Tidak Aktif',
                        'Berakhir' => 'Berakhir',
                    ]),

                SelectFilter::make('id_jenis_mitra')
                    ->label('Jenis Mitra')
                    ->relationship(
                        'jenisMitra',
                        'nama_jenis_mitra'
                    ),

            ])

            ->recordActions([

                ViewAction::make()
                    ->label('View')
                    ->color('info')
                    ->modalHeading('Detail Mitra')
                    ->modalWidth('2xl')
                    ->infolist([

                        Section::make('Informasi Mitra')
                            ->icon('heroicon-o-user-group')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('nama_mitra')
                                    ->label('Nama Mitra')
                                    ->weight('bold')
                                    ->size('lg')
                                    ->columnSpanFull(),

                                TextEntry::make('jenisMitra.nama_jenis_mitra')
                                    ->label('Jenis Mitra'),

                                TextEntry::make('status_kerja_sama')
                                    ->label('Status Kerja Sama')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'Aktif' => 'success',
                                        'Tidak Aktif' => 'warning',
                                        'Berakhir' => 'danger',
                                        default => 'gray',
                                    }),

                                TextEntry::make('periode_mulai')
                                    ->label('Periode Mulai Kerja Sama')
                                    ->formatStateUsing(
                                        fn ($state) => self::formatTanggal($state)
                                    ),

                                TextEntry::make('periode_selesai')
                                    ->label('Periode Selesai Kerja Sama')
                                    ->formatStateUsing(
                                        fn ($state) => $state
                                            ? self::formatTanggal($state)
                                            : 'Belum ditentukan'
                                    ),

                            ]),

                    ]),

                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Mitra')
                    ->modalWidth('2xl')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make()
                    ->label('Delete')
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
                'class' => 'mitra-table',
            ]);
    }
}