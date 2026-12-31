<?php

namespace App\Filament\Resources\PengukuranSdgs\Tables;

use App\Models\IndikatorSdg;
use App\Models\PengukuranSdg;
use App\Services\PengukuranSdgService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;

class PengukuranSdgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // ID PENGUKURAN
                TextColumn::make('id_pengukuran')
                    ->label('No.')
                    ->rowIndex(),

                // INDIKATOR SDGs
                TextColumn::make('indikator.nama_indikator')
                    ->label('Indikator SDGs')
                    ->searchable()
                    ->sortable(),

                // JENIS PERIODE
                TextColumn::make('jenis_periode')
                    ->label('Jenis Periode')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'bulanan' ? 'info' : 'success'
                    )
                    ->size('lg')
                    ->weight('bold'),

                // BULAN
                TextColumn::make('bulan')
                    ->label('Bulan')
                    ->formatStateUsing(fn ($state) => $state
                        ? [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ][$state] ?? '-'
                        : '-'
                    ),

                // TAHUN
                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),

                // NILAI PENGUKURAN
                TextColumn::make('nilai')
                    ->label('Nilai')
                    ->formatStateUsing(function ($state, $record) {
                        $namaIndikator = strtolower(
                            $record->indikator?->nama_indikator ?? ''
                        );

                        if (str_contains($namaIndikator, 'pendapatan')) {
                            return 'Rp' . number_format(
                                (float) $state,
                                0,
                                ',',
                                '.'
                            );
                        }

                        if (
                            str_contains($namaIndikator, 'jumlah') ||
                            str_contains($namaIndikator, 'transaksi')
                        ) {
                            return number_format(
                                (float) $state,
                                0,
                                ',',
                                '.'
                            );
                        }

                        return number_format(
                            (float) $state,
                            2,
                            ',',
                            '.'
                        );
                    })
                    ->sortable(),

                // KETERANGAN
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50)
                    ->wrap(),

            ])

            // FILTER DATA
            ->filters([

                // FILTER INDIKATOR SDGs
                SelectFilter::make('id_indikator')
                    ->label('Indikator SDGs')
                    ->options(fn () => IndikatorSdg::query()
                        ->orderBy('nama_indikator')
                        ->pluck('nama_indikator', 'id_indikator')
                        ->all()
                    )
                    ->searchable(),

                // FILTER JENIS PERIODE
                SelectFilter::make('jenis_periode')
                    ->label('Jenis Periode')
                    ->options([
                        'bulanan' => 'Bulanan',
                        'tahunan' => 'Tahunan',
                    ]),

                // FILTER TAHUN
                Filter::make('tahun')
                    ->label('Tahun')
                    ->form([
                        TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->placeholder('Masukkan tahun')
                            ->minValue(2000)
                            ->maxValue(2100),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['tahun'] ?? null,
                            fn ($query, $tahun) =>
                                $query->where('tahun', $tahun)
                        );
                    }),

            ])

            // AKSI PER RECORD
            ->recordActions([

                // DETAIL
                ViewAction::make()
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Detail Pengukuran SDGs')
                    ->modalWidth('2xl')
                    ->modalCancelActionLabel('Tutup'),

                // EDIT
                EditAction::make()
                    ->using(function ($record, array $data) {

                        $hasil = app(PengukuranSdgService::class)->hitung(
                            (int) $data['id_indikator'],
                            $data['jenis_periode'],
                            (int) $data['tahun'],
                            isset($data['bulan']) && $data['bulan'] !== ''
                                ? (int) $data['bulan']
                                : null
                        );

                        $record->update([
                            'id_indikator' => $hasil['id_indikator'],
                            'jenis_periode' => $hasil['jenis_periode'],
                            'bulan' => $hasil['bulan'],
                            'tahun' => $hasil['tahun'],
                            'nilai' => $hasil['nilai'],
                            'keterangan' => $hasil['keterangan'],
                        ]);

                        return $record;
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                // HAPUS
                DeleteAction::make()
                    ->label('Hapus')
                    ->successNotificationTitle('Berhasil Dihapus')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil Dihapus')
                            ->body('Data berhasil dihapus.')
                    ),

            ])

            // AKSI HAPUS TERPILIH
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->extraAttributes([
                'class' => 'pengukuran-sdgs-table',
            ]);
    }
}
