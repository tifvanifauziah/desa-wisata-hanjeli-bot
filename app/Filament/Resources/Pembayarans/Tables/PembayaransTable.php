<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use App\Http\Controllers\TelegramBotController;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_pembayaran')
                    ->label('ID Pembayaran')
                    ->sortable(),

                TextColumn::make('id_pemesanan')
                    ->label('ID Pemesanan')
                    ->sortable(),

                TextColumn::make('pemesanan.wisatawan.nama')
                    ->label('Nama Pemesan')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('pemesanan.nama_rombongan')
                    ->label('Nama Rombongan')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('tanggal_bayar')
                    ->label('Tanggal dan Jam Pembayaran')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('nominal')
                    ->label('Total Dibayar')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' . number_format(
                            (float) $state,
                            0,
                            ',',
                            '.'
                        )
                    )
                    ->sortable(),

                TextColumn::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->searchable()
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Tunai' => 'info',
                        'Transfer Bank' => 'warning',
                        'Qris' => 'success',
                        default => 'gray',
                    }),
                    

                ImageColumn::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->getStateUsing(
                        fn (Pembayaran $record) =>
                            $record->bukti_pembayaran
                                ? asset('storage/' . $record->bukti_pembayaran)
                                : null
                    )
                    ->height(80)
                    ->width(120),

                TextColumn::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'gray',
                        'Menunggu Verifikasi' => 'warning',
                        'Terverifikasi' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('alasan_penolakan')
                    ->label('Alasan Penolakan')
                    ->getStateUsing(
                        fn (Pembayaran $record) =>
                            $record->status_pembayaran === 'Ditolak'
                                ? $record->alasan_penolakan
                                : null
                    )
                    ->placeholder('-')
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('keterangan_penolakan')
                    ->label('Keterangan Penolakan')
                    ->getStateUsing(
                        fn (Pembayaran $record) =>
                            $record->status_pembayaran === 'Ditolak'
                                ? $record->keterangan_penolakan
                                : null
                    )
                    ->placeholder('-')
                    ->wrap()
                    ->toggleable(),

            ])

            ->filters([

                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                        'Terverifikasi' => 'Terverifikasi',
                        'Ditolak' => 'Ditolak',
                    ])
                    ->placeholder('Semua Status'),

                Filter::make('periode')
                    ->label('Periode Pembayaran')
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
                                    $query->whereMonth('tanggal_bayar', $bulan)
                            )
                            ->when(
                                $data['tahun'] ?? null,
                                fn (Builder $query, $tahun) =>
                                    $query->whereYear('tanggal_bayar', $tahun)
                            );
                    }),

            ])

            ->recordActions([

                // DOWNLOAD PDF
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(
                        fn (Pembayaran $record) => route(
                            'pembayaran.pdf',
                            ['id' => $record->id_pembayaran]
                        )
                    )
                    ->openUrlInNewTab(),

                // LIHAT PEMBAYARAN
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                // EDIT PEMBAYARAN
                EditAction::make()
                    ->visible(fn () => Auth::user()?->isAdmin() ?? false),

                // HAPUS PEMBAYARAN
                DeleteAction::make()
                    ->visible(fn () => Auth::user()?->isAdmin() ?? false),

                // VERIFIKASI PEMBAYARAN
                Action::make('verifikasi')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->button()
                    ->size('lg')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran')
                    ->modalDescription(
                        'Pastikan nominal dan bukti pembayaran sudah sesuai sebelum diverifikasi.'
                    )
                    ->visible(
                        fn (Pembayaran $record) =>
                            Auth::user()?->isAdmin()
                            && $record->status_pembayaran === 'Menunggu Verifikasi'
                    )
                    ->action(function (Pembayaran $record) {

                        abort_unless(Auth::user()?->isAdmin(), 403);

                        $adminId = Auth::id();

                        try {
                            DB::transaction(function () use ($record, $adminId) {

                                $pembayaran = Pembayaran::where(
                                    'id_pembayaran',
                                    $record->id_pembayaran
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                if (
                                    $pembayaran->status_pembayaran
                                    !== 'Menunggu Verifikasi'
                                ) {
                                    throw new \RuntimeException(
                                        'Pembayaran sudah diproses sebelumnya.'
                                    );
                                }

                                $pemesanan = Pemesanan::where(
                                    'id_pemesanan',
                                    $pembayaran->id_pemesanan
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                if (
                                    $pemesanan->status_pemesanan === 'Dibatalkan'
                                ) {
                                    throw new \RuntimeException(
                                        'Pemesanan sudah dibatalkan.'
                                    );
                                }

                                // Nominal pembayaran pada data ini.
                                $totalDibayar = (float) $pembayaran->nominal;
                                $totalTagihan = (float) $pemesanan->total_biaya;

                                if ($totalDibayar <= 0) {
                                    throw new \RuntimeException(
                                        'Nominal pembayaran tidak valid.'
                                    );
                                }

                                if ($totalDibayar > $totalTagihan) {
                                    throw new \RuntimeException(
                                        'Nominal pembayaran melebihi total tagihan.'
                                    );
                                }

                                $pembayaran->update([
                                    'id_user' => $adminId,
                                    'status_pembayaran' => 'Terverifikasi',
                                    'tanggal_bayar' => now(),
                                    'alasan_penolakan' => null,
                                    'keterangan_penolakan' => null,
                                ]);

                                $pemesanan->update([
                                    'status_pemesanan' =>
                                        $totalDibayar >= $totalTagihan
                                            ? 'Selesai'
                                            : 'Menunggu Pembayaran',
                                ]);
                            });

                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Verifikasi gagal')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        // Notifikasi Telegram tetap dipertahankan.
                        $berhasil = TelegramBotController::notifyPaymentStatus(
                            $record->fresh()
                        );

                        Notification::make()
                            ->title('Pembayaran berhasil diverifikasi')
                            ->body(
                                $berhasil
                                    ? 'Status pembayaran berhasil diperbarui dan notifikasi Telegram berhasil dikirim.'
                                    : 'Status pembayaran berhasil diperbarui, tetapi notifikasi Telegram gagal dikirim.'
                            )
                            ->{$berhasil ? 'success' : 'warning'}()
                            ->send();
                    }),

                // TOLAK PEMBAYARAN
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->button()
                    ->size('lg')
                    ->color('danger')
                    ->modalHeading('Tolak Pembayaran')
                    ->modalSubmitActionLabel('Tolak Pembayaran')
                    ->schema([

                        Select::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->options([
                                'Bukti pembayaran tidak jelas (gambar buram, terpotong, atau tidak terbaca).' =>
                                    '1. Bukti pembayaran tidak jelas',

                                'Nominal pembayaran tidak sesuai dengan total tagihan.' =>
                                    '2. Nominal pembayaran tidak sesuai',

                                'Bukti pembayaran palsu atau tidak valid.' =>
                                    '3. Bukti pembayaran palsu atau tidak valid',

                                'Pembayaran tidak ditemukan saat dilakukan pengecekan.' =>
                                    '4. Pembayaran tidak ditemukan',

                                'Status transaksi gagal atau dibatalkan.' =>
                                    '5. Status transaksi gagal atau dibatalkan',

                                'Bukti pembayaran tidak sesuai dengan pesanan.' =>
                                    '6. Bukti pembayaran tidak sesuai pesanan',

                                'Bukti pembayaran duplikat (sudah pernah digunakan).' =>
                                    '7. Bukti pembayaran duplikat',

                                'Pembayaran dikirim ke rekening tujuan yang tidak sesuai.' =>
                                    '8. Rekening tujuan tidak sesuai',

                                'Bukti pembayaran tidak lengkap (informasi transaksi tidak terlihat).' =>
                                    '9. Bukti pembayaran tidak lengkap',

                                'Alasan lainnya' => '10. Alasan lainnya',
                            ])
                            ->placeholder('Pilih alasan penolakan')
                            ->required()
                            ->live(),

                        Textarea::make('keterangan_penolakan')
                            ->label('Keterangan Penolakan')
                            ->placeholder(
                                'Masukkan alasan penolakan secara lengkap...'
                            )
                            ->rows(3)
                            ->visible(
                                fn (Get $get): bool =>
                                    $get('alasan_penolakan') === 'Alasan lainnya'
                            )
                            ->required(
                                fn (Get $get): bool =>
                                    $get('alasan_penolakan') === 'Alasan lainnya'
                            ),

                    ])
                    ->visible(
                        fn (Pembayaran $record) =>
                            Auth::user()?->isAdmin()
                            && $record->status_pembayaran === 'Menunggu Verifikasi'
                    )
                    ->action(function (array $data, Pembayaran $record) {

                        abort_unless(Auth::user()?->isAdmin(), 403);

                        $adminId = Auth::id();

                        try {
                            DB::transaction(function () use (
                                $record,
                                $adminId,
                                $data
                            ) {
                                $pembayaran = Pembayaran::where(
                                    'id_pembayaran',
                                    $record->id_pembayaran
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                if (
                                    $pembayaran->status_pembayaran
                                    !== 'Menunggu Verifikasi'
                                ) {
                                    throw new \RuntimeException(
                                        'Pembayaran sudah diproses sebelumnya.'
                                    );
                                }

                                $pembayaran->update([
                                    'id_user' => $adminId,
                                    'status_pembayaran' => 'Ditolak',
                                    'alasan_penolakan' => $data['alasan_penolakan'],
                                    'keterangan_penolakan' =>
                                        $data['alasan_penolakan'] === 'Alasan lainnya'
                                            ? ($data['keterangan_penolakan'] ?? null)
                                            : null,
                                ]);
                            });

                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Gagal menolak pembayaran')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        $berhasil = TelegramBotController::notifyPaymentStatus(
                            $record->fresh()
                        );

                        Notification::make()
                            ->title('Pembayaran ditolak')
                            ->body(
                                $berhasil
                                    ? 'Alasan penolakan berhasil disimpan dan notifikasi Telegram berhasil dikirim.'
                                    : 'Alasan penolakan berhasil disimpan, tetapi notifikasi Telegram gagal dikirim.'
                            )
                            ->{$berhasil ? 'success' : 'warning'}()
                            ->send();
                    }),

            ])

            ->toolbarActions([

                // DOWNLOAD SEMUA PDF
                Action::make('downloadAllPdf')
                    ->label('Download Semua PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(function ($livewire) {

                        $periode = $livewire->getTableFilterState('periode') ?? [];

                        return route(
                            'pembayaran.pdf.all',
                            array_filter([
                                'bulan' => $periode['bulan'] ?? null,
                                'tahun' => $periode['tahun'] ?? null,
                            ])
                        );
                    })
                    ->openUrlInNewTab(),

                // HAPUS BANYAK DATA
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->isAdmin() ?? false),
                ]),

            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'pembayaran-table',
            ]);
    }
}
