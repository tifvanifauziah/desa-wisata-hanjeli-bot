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

                // ID PEMBAYARAN
                TextColumn::make('id_pembayaran')
                    ->label('ID Pembayaran')
                    ->sortable(),

                // ID PEMESANAN
                TextColumn::make('id_pemesanan')
                    ->label('ID Pemesanan')
                    ->sortable(),

                // NAMA PEMESAN
                TextColumn::make('pemesanan.wisatawan.nama')
                    ->label('Nama Pemesan')
                    ->placeholder('-')
                    ->searchable(),

                // NAMA ROMBONGAN
                TextColumn::make('pemesanan.nama_rombongan')
                    ->label('Nama Rombongan')
                    ->placeholder('-')
                    ->searchable(),

                // TANGGAL DAN JAM PEMBAYARAN
                TextColumn::make('tanggal_bayar')
                    ->label('Tanggal dan Jam Pembayaran')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->placeholder('-')
                    ->sortable(),

                // NOMINAL
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' . number_format(
                            (float) $state,
                            0,
                            ',',
                            '.'
                        )
                    )
                    ->sortable(),

                // METODE PEMBAYARAN
                TextColumn::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->searchable(),

                // BUKTI PEMBAYARAN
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

                // STATUS PEMBAYARAN
                TextColumn::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'gray',
                        'Menunggu Verifikasi' => 'warning',
                        'Terverifikasi' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                // ALASAN PENOLAKAN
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

                // KETERANGAN PENOLAKAN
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

            // ==========================================
            // FILTER PEMBAYARAN
            // ==========================================
            ->filters([

                // FILTER STATUS PEMBAYARAN
                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                        'Terverifikasi' => 'Terverifikasi',
                        'Ditolak' => 'Ditolak',
                    ])
                    ->placeholder('Semua Status'),

                // FILTER PERIODE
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
                            ->helperText('Masukkan tahun, contoh: 2026'),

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

            // ==========================================
            // AKSI PER BARIS
            // ==========================================
            ->recordActions([

                // DOWNLOAD PDF SATUAN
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

                // VIEW
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                // EDIT - ADMIN
                EditAction::make()
                    ->visible(
                        fn () => Auth::user()?->isAdmin() ?? false
                    ),

                // DELETE - ADMIN
                DeleteAction::make()
                    ->visible(
                        fn () => Auth::user()?->isAdmin() ?? false
                    ),

                // ======================================
                // VERIFIKASI PEMBAYARAN
                // ======================================
                Action::make('verifikasi')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->iconSize('lg')
                    ->button()
                    ->size('lg')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran')
                    ->modalDescription(
                        'Apakah kamu yakin bukti pembayaran ini sudah sesuai?'
                    )
                    ->visible(
                        fn (Pembayaran $record) =>
                            Auth::user()?->isAdmin()
                            && $record->status_pembayaran === 'Menunggu Verifikasi'
                    )
                    ->action(function (Pembayaran $record) {

                        abort_unless(
                            Auth::user()?->isAdmin(),
                            403
                        );

                        $adminId = Auth::id();

                        if (!$adminId) {
                            Notification::make()
                                ->title('Gagal memverifikasi')
                                ->body('Admin yang sedang login tidak ditemukan.')
                                ->danger()
                                ->send();

                            return;
                        }

                        DB::transaction(function () use ($record, $adminId) {

                            $record->update([
                                'id_user' => $adminId,
                                'tanggal_bayar' => now(),
                                'status_pembayaran' => 'Terverifikasi',
                                'alasan_penolakan' => null,
                                'keterangan_penolakan' => null,
                            ]);

                            Pemesanan::where(
                                'id_pemesanan',
                                $record->id_pemesanan
                            )->update([
                                'status_pemesanan' => 'Selesai',
                            ]);
                        });

                        $berhasil = TelegramBotController::notifyPaymentStatus(
                            $record->fresh()
                        );

                        if ($berhasil) {
                            Notification::make()
                                ->title('Pembayaran berhasil diverifikasi')
                                ->body(
                                    'ID Admin: ' . $adminId .
                                    ' | Notifikasi Telegram berhasil dikirim.'
                                )
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Pembayaran terverifikasi')
                                ->body(
                                    'Status pembayaran berhasil diperbarui, tetapi notifikasi Telegram gagal dikirim.'
                                )
                                ->warning()
                                ->send();
                        }
                    }),

                // ======================================
                // TOLAK PEMBAYARAN
                // ======================================
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->iconSize('lg')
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
                                    '2. Nominal pembayaran tidak sesuai dengan total tagihan',

                                'Bukti pembayaran palsu atau tidak valid.' =>
                                    '3. Bukti pembayaran palsu atau tidak valid',

                                'Pembayaran tidak ditemukan saat dilakukan pengecekan.' =>
                                    '4. Pembayaran tidak ditemukan saat dilakukan pengecekan',

                                'Status transaksi gagal atau dibatalkan.' =>
                                    '5. Status transaksi gagal atau dibatalkan',

                                'Bukti pembayaran tidak sesuai dengan pesanan.' =>
                                    '6. Bukti pembayaran tidak sesuai dengan pesanan',

                                'Bukti pembayaran duplikat (sudah pernah digunakan).' =>
                                    '7. Bukti pembayaran duplikat',

                                'Pembayaran dikirim ke rekening tujuan yang tidak sesuai.' =>
                                    '8. Pembayaran dikirim ke rekening tujuan yang tidak sesuai',

                                'Bukti pembayaran tidak lengkap (informasi transaksi tidak terlihat).' =>
                                    '9. Bukti pembayaran tidak lengkap',

                                'Alasan lainnya' =>
                                    '10. Alasan lainnya',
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

                        abort_unless(
                            Auth::user()?->isAdmin(),
                            403
                        );

                        $adminId = Auth::id();

                        if (!$adminId) {
                            Notification::make()
                                ->title('Gagal menolak pembayaran')
                                ->body('Admin yang sedang login tidak ditemukan.')
                                ->danger()
                                ->send();

                            return;
                        }

                        DB::transaction(function () use ($record, $adminId, $data) {

                            $record->update([
                                'id_user' => $adminId,
                                'status_pembayaran' => 'Ditolak',
                                'alasan_penolakan' => $data['alasan_penolakan'],
                                'keterangan_penolakan' =>
                                    $data['alasan_penolakan'] === 'Alasan lainnya'
                                        ? ($data['keterangan_penolakan'] ?? null)
                                        : null,
                            ]);
                        });

                        $berhasil = TelegramBotController::notifyPaymentStatus(
                            $record->fresh()
                        );

                        if ($berhasil) {
                            Notification::make()
                                ->title('Pembayaran berhasil ditolak')
                                ->body(
                                    'Alasan penolakan berhasil disimpan dan notifikasi Telegram berhasil dikirim.'
                                )
                                ->danger()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Pembayaran ditolak')
                                ->body(
                                    'Alasan penolakan berhasil disimpan, tetapi notifikasi Telegram gagal dikirim.'
                                )
                                ->warning()
                                ->send();
                        }
                    }),

            ])

            // ==========================================
            // TOOLBAR TABEL
            // DOWNLOAD PDF SEJAJAR DENGAN SEARCH
            // ==========================================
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

                // BULK DELETE - ADMIN
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(
                            fn () => Auth::user()?->isAdmin() ?? false
                        ),
                ]),

            ])

            // ==========================================
            // PAGINATION
            // ==========================================
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            // ==========================================
            // CSS CLASS
            // ==========================================
            ->extraAttributes([
                'class' => 'pembayaran-table',
            ]);
    }
}
