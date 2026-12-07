<?php

namespace App\Filament\Resources\Pemesanans\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Pemesanan;

class PemesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pemesanan')
                    ->label('ID Pemesanan')
                    ->sortable(),

                TextColumn::make('wisatawan.nama')
                    ->label('Nama Pemesanan')
                    ->searchable(),

                TextColumn::make('nama_rombongan')
                    ->label('Nama Rombongan')
                    ->searchable(),

                TextColumn::make('jadwalKunjungan.tanggal')
                    ->label('Tanggal Kunjungan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('paketWisata.nama_paket')
                    ->label('Paket Wisata')
                    ->searchable(),

                TextColumn::make('tanggal_pesan')
                    ->label('Tanggal Pesan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jumlah_wisatawan')
                    ->label('Jumlah Wisatawan')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('total_biaya')
                    ->label('Total Biaya')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' . number_format(
                            (float) $state,
                            0,
                            ',',
                            '.'
                        )
                    )
                    ->sortable(),

                TextColumn::make('status_pemesanan')
                    ->label('Status Pemesanan')
                    ->badge()
                    ->color(fn (?string $state): string => match (strtolower($state ?? '')) {
                        'menunggu pembayaran' => 'warning',
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('status_kunjungan')
                    ->label('Status Kunjungan')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->status_pemesanan !== 'Selesai'
                            ? '-'
                            : ($state ?? 'Belum Terlaksana')
                    )
                    ->badge()
                    ->color(fn ($state, $record): string =>
                        match (true) {
                            $record->status_pemesanan !== 'Selesai' => 'gray',
                            $record->status_kunjungan === 'Terlaksana' => 'success',
                            default => 'warning',
                        }
                    ),
            ])

            ->filters([
                SelectFilter::make('status_pemesanan')
                    ->label('Status Pemesanan')
                    ->options([
                        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                        'Selesai' => 'Selesai',
                        'Dibatalkan' => 'Dibatalkan',
                    ]),

                SelectFilter::make('status_kunjungan')
                    ->label('Status Kunjungan')
                    ->options([
                        'Belum Terlaksana' => 'Belum Terlaksana',
                        'Terlaksana' => 'Terlaksana',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $status = $data['value'] ?? null;

                        return $query
                            ->when(
                                $status === 'Belum Terlaksana',
                                fn (Builder $query) => $query
                                    ->where('status_pemesanan', 'Selesai')
                                    ->where(function (Builder $query) {
                                        $query->whereNull('status_kunjungan')
                                            ->orWhere('status_kunjungan', 'Belum Terlaksana');
                                    })
                            )
                            ->when(
                                $status === 'Terlaksana',
                                fn (Builder $query) => $query
                                    ->where('status_pemesanan', 'Selesai')
                                    ->where('status_kunjungan', 'Terlaksana')
                            );
                    }),

                Filter::make('periode')
                    ->label('Periode Pemesanan')
                    ->schema([
                        Select::make('bulan')
                            ->label('Bulan')
                            ->options([
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ])
                            ->placeholder('Semua Bulan'),

                        TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->minLength(4)
                            ->maxLength(4)
                            ->placeholder('Masukkan tahun')
                            ->helperText('Contoh: 2026'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['bulan'] ?? null,
                                fn (Builder $query, $bulan) =>
                                    $query->whereMonth('tanggal_pesan', $bulan)
                            )
                            ->when(
                                $data['tahun'] ?? null,
                                fn (Builder $query, $tahun) =>
                                    $query->whereYear('tanggal_pesan', $tahun)
                            );
                    }),
            ])

            ->recordActions([
                Action::make('konfirmasiKunjungan')
                    ->label('Konfirmasi Kunjungan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Kunjungan')
                    ->modalDescription(
                        'Apakah rombongan wisatawan benar-benar sudah menyelesaikan kunjungan?'
                    )
                    ->modalSubmitActionLabel('Ya, Konfirmasi')
                    ->visible(fn ($record): bool =>
                        $record->status_pemesanan === 'Selesai'
                        && $record->status_kunjungan !== 'Terlaksana'
                    )
                    ->action(function ($record): void {
                        $record->forceFill([
                            'status_kunjungan' => 'Terlaksana',
                        ])->save();

                        Notification::make()
                            ->title('Kunjungan berhasil dikonfirmasi')
                            ->body('Status kunjungan telah diubah menjadi Terlaksana.')
                            ->success()
                            ->send();
                    }),

                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (Pemesanan $record) => route(
                        'pemesanan.pdf',
                        ['id' => $record->id_pemesanan]
                    ))
                    ->openUrlInNewTab(),

                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                EditAction::make(),

                DeleteAction::make(),
            ])

            // AKSI TOOLBAR: DOWNLOAD PDF DI DEKAT SEARCH DAN FILTER
            ->toolbarActions([
                Action::make('downloadAllPdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(function ($livewire) {
                        $periode = $livewire->getTableFilterState('periode') ?? [];

                        $statusPemesanan = $livewire->getTableFilterState('status_pemesanan') ?? [];
                        $statusKunjungan = $livewire->getTableFilterState('status_kunjungan') ?? [];

                        $params = [
                            'bulan' => $periode['bulan'] ?? null,
                            'tahun' => $periode['tahun'] ?? null,
                            'status_pemesanan' => $statusPemesanan['value'] ?? null,
                            'status_kunjungan' => $statusKunjungan['value'] ?? null,
                        ];

                        return route(
                            'pemesanan.pdf.all',
                            array_filter($params, fn ($value) =>
                                $value !== null && $value !== ''
                            )
                        );
                    })
                    ->openUrlInNewTab(),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            // CLASS KHUSUS CSS TABEL PEMESANAN
            ->extraAttributes([
                'class' => 'pemesanan-table',
            ]);
    }
}
