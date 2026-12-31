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
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaransTable
{
    /**
     * Mengirim status pembayaran (dan e-ticket jika terverifikasi)
     * ke Telegram wisatawan, lalu mengembalikan keterangannya.
     */
    private static function kirimNotifikasiTelegram(Pembayaran $pembayaran): string
    {
        if (blank($pembayaran->pemesanan?->wisatawan?->telegram_chat_id)) {
            return 'Wisatawan tidak terhubung ke Telegram, jadi notifikasi tidak dikirim.';
        }

        return TelegramBotController::notifyPaymentStatus($pembayaran->fresh())
            ? 'Notifikasi Telegram berhasil dikirim.'
            : 'Namun, notifikasi Telegram gagal dikirim.';
    }

    /**
     * Mengecek apakah pembayaran atau pemesanannya
     * sudah digunakan dalam pembagian pendapatan.
     */
    private static function sudahDigunakanDalamPembagian(Pembayaran $pembayaran): bool
    {
        $pembayaranSudahDibagikan = DB::table('pembagian_pendapatan')
            ->where('id_pembayaran', $pembayaran->id_pembayaran)
            ->exists();

        $pemesananSudahDibagikan = DB::table('detail_pembagian_pendapatan')
            ->where('id_pemesanan', $pembayaran->id_pemesanan)
            ->exists();

        return $pembayaranSudahDibagikan || $pemesananSudahDibagikan;
    }

    public static function configure(Table $table): Table
    {
        return $table

            // SATU BARIS UNTUK SETIAP PEMESANAN.
            // Prioritaskan pembayaran yang masih Menunggu Verifikasi.
            // Jika belum ada, tampilkan pembayaran dengan ID terbaru.
            ->modifyQueryUsing(function (Builder $query) {
                $query
                    ->whereIn(
                        'id_pembayaran',
                        Pembayaran::query()
                            ->selectRaw("
                                COALESCE(
                                    MAX(
                                        CASE
                                            WHEN status_pembayaran = 'Menunggu Verifikasi'
                                            THEN id_pembayaran
                                        END
                                    ),
                                    MAX(id_pembayaran)
                                )
                            ")
                            ->groupBy('id_pemesanan')
                    )
                    ->with([
                        'pemesanan.wisatawan',
                        'pemesanan.pembayarans',
                    ])
                    // Urutan ini menjadi acuan nomor No. (rowIndex) dan notifikasi.
                    ->orderBy('id_pemesanan');
            })

            ->columns([

                // NOMOR URUT OTOMATIS
                TextColumn::make('id_pemesanan')
                    ->label('No.')
                    ->rowIndex()
                    ->sortable(query: fn (Builder $query, string $direction) =>
                        $query->reorder('id_pemesanan', $direction)
                    ),

                TextColumn::make('pemesanan.wisatawan.nama')
                    ->label('Nama Pemesan')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('pemesanan.nama_rombongan')
                    ->label('Nama Rombongan')
                    ->placeholder('-')
                    ->limit(30)
                    ->tooltip(fn (Pembayaran $record): ?string =>
                        filled($record->pemesanan?->nama_rombongan)
                            ? $record->pemesanan->nama_rombongan
                            : null
                    )
                    ->searchable(),

                TextColumn::make('total_tagihan')
                    ->label('Total Tagihan')
                    ->state(fn (Pembayaran $record) =>
                        (float) ($record->pemesanan?->total_biaya ?? 0)
                    )
                    ->formatStateUsing(fn ($state) =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    ),

                TextColumn::make('total_dibayar')
                    ->label('Total Dibayar')
                    ->state(fn (Pembayaran $record) =>
                        (float) ($record->pemesanan?->pembayarans
                            ->where('status_pembayaran', 'Terverifikasi')
                            ->sum('nominal') ?? 0)
                    )
                    ->formatStateUsing(fn ($state) =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    ),

                TextColumn::make('sisa_tagihan')
                    ->label('Sisa Tagihan')
                    ->state(function (Pembayaran $record) {
                        $pemesanan = $record->pemesanan;

                        if (! $pemesanan) {
                            return 0;
                        }

                        $dibayar = (float) $pemesanan->pembayarans
                            ->where('status_pembayaran', 'Terverifikasi')
                            ->sum('nominal');

                        return max(
                            0,
                            (float) $pemesanan->total_biaya - $dibayar
                        );
                    })
                    ->formatStateUsing(fn ($state) =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->color(fn ($state) =>
                        (float) $state > 0 ? 'danger' : 'success'
                    ),

                TextColumn::make('metode_ringkasan')
                    ->label('Metode Pembayaran')
                    ->state(function (Pembayaran $record) {
                        $metodePembayaran = $record->pemesanan?->metode_pembayaran;

                        if (blank($metodePembayaran) || $metodePembayaran === 'Belum Dibayar') {
                            $metodePembayaran = $record->pemesanan?->pembayarans
                                ->filter(fn ($p) =>
                                    filled($p->metode_pembayaran)
                                    && $p->metode_pembayaran !== 'Belum Dibayar'
                                )
                                ->sortByDesc('id_pembayaran')
                                ->first()
                                ?->metode_pembayaran;
                        }

                        return $metodePembayaran ?: 'Belum Dibayar';
                    })
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'Transfer Bank' => 'warning',
                        'QRIS', 'Qris' => 'success',
                        'Tunai' => 'info',
                        default => 'gray',
                    }),

                ImageColumn::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->getStateUsing(function (Pembayaran $record) {
                        $bukti = $record->pemesanan?->pembayarans
                            ->filter(fn ($p) => filled($p->bukti_pembayaran))
                            ->sortByDesc('id_pembayaran')
                            ->first()
                            ?->bukti_pembayaran;

                        return $bukti
                            ? asset('storage/' . $bukti)
                            : null;
                    })
                    ->height(80)
                    ->width(120),

                TextColumn::make('status_ringkasan')
                    ->label('Status Pembayaran')
                    ->state(function (Pembayaran $record) {
                        $pemesanan = $record->pemesanan;

                        if (! $pemesanan) {
                            return '-';
                        }

                        $riwayat = $pemesanan->pembayarans;

                        if ($riwayat->contains(
                            'status_pembayaran',
                            'Menunggu Verifikasi'
                        )) {
                            return 'Menunggu Verifikasi';
                        }

                        $totalDibayar = (float) $riwayat
                            ->where('status_pembayaran', 'Terverifikasi')
                            ->sum('nominal');

                        $totalTagihan = (float) $pemesanan->total_biaya;

                        if ($totalDibayar >= $totalTagihan) {
                            return 'Terverifikasi';
                        }

                        if ($riwayat->contains(
                            'status_pembayaran',
                            'Ditolak'
                        )) {
                            return 'Ditolak';
                        }

                        return 'Menunggu Pembayaran';
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'gray',
                        'Menunggu Verifikasi' => 'warning',
                        'Terverifikasi' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),

                // PEMBAYARAN TERAKHIR - TANGGAL DAN JAM WIB
                TextColumn::make('tanggal_terakhir')
                    ->label('Pembayaran Terakhir')
                    ->state(fn (Pembayaran $record) =>
                        $record->pemesanan?->pembayarans
                            ->filter(fn ($p) => $p->tanggal_bayar !== null)
                            ->sortByDesc('tanggal_bayar')
                            ->first()
                            ?->tanggal_bayar
                    )
                    ->dateTime('d M Y H:i', timezone: 'Asia/Jakarta')
                    ->placeholder('-'),

            ])

            ->filters([

                // FILTER STATUS
                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                        'Terverifikasi' => 'Terverifikasi',
                        'Ditolak' => 'Ditolak',
                    ])
                    ->query(function (Builder $query, array $data) {
                        $status = $data['value'] ?? null;

                        if (! $status) {
                            return $query;
                        }

                        return $query->whereHas(
                            'pemesanan',
                            function (Builder $q) use ($status) {

                                if ($status === 'Menunggu Verifikasi') {
                                    $q->whereHas(
                                        'pembayarans',
                                        fn (Builder $p) => $p->where(
                                            'status_pembayaran',
                                            $status
                                        )
                                    );

                                    return;
                                }

                                if ($status === 'Ditolak') {
                                    $q->whereHas(
                                        'pembayarans',
                                        fn (Builder $p) => $p->where(
                                            'status_pembayaran',
                                            'Ditolak'
                                        )
                                    );

                                    return;
                                }

                                if ($status === 'Terverifikasi') {
                                    $q->whereRaw(
                                        '(SELECT COALESCE(SUM(nominal), 0)
                                        FROM pembayarans
                                        WHERE pembayarans.id_pemesanan = pemesanans.id_pemesanan
                                        AND status_pembayaran = ?) >= pemesanans.total_biaya',
                                        ['Terverifikasi']
                                    );

                                    return;
                                }

                                $q->whereRaw(
                                    '(SELECT COALESCE(SUM(nominal), 0)
                                    FROM pembayarans
                                    WHERE pembayarans.id_pemesanan = pemesanans.id_pemesanan
                                    AND status_pembayaran = ?) < pemesanans.total_biaya',
                                    ['Terverifikasi']
                                )->whereDoesntHave(
                                    'pembayarans',
                                    fn (Builder $p) => $p->where(
                                        'status_pembayaran',
                                        'Menunggu Verifikasi'
                                    )
                                );
                            }
                        );
                    }),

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

                        Select::make('tahun')
                            ->label('Tahun')
                            ->options(
                                collect(range(now()->year - 5, now()->year + 1))
                                    ->mapWithKeys(fn ($tahun) => [
                                        $tahun => (string) $tahun,
                                    ])
                                    ->toArray()
                            )
                            ->placeholder('Semua Tahun'),

                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when(
                                $data['bulan'] ?? null,
                                fn (Builder $q, $bulan) =>
                                    $q->whereHas(
                                        'pemesanan.pembayarans',
                                        fn (Builder $p) =>
                                            $p->whereMonth('tanggal_bayar', $bulan)
                                    )
                            )
                            ->when(
                                $data['tahun'] ?? null,
                                fn (Builder $q, $tahun) =>
                                    $q->whereHas(
                                        'pemesanan.pembayarans',
                                        fn (Builder $p) =>
                                            $p->whereYear('tanggal_bayar', $tahun)
                                    )
                            );
                    }),

            ])

            ->recordActions([

                // DOWNLOAD PDF
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (Pembayaran $record) =>
                        route('pembayaran.pdf', [
                            'id' => $record->id_pembayaran,
                        ])
                    )
                    ->openUrlInNewTab(),

                // VIEW
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                // EDIT
                EditAction::make()
                    ->visible(fn () =>
                        Auth::user()?->isAdmin() ?? false
                    )
                       ->successNotification(
                            Notification::make()
                                ->success()
                                ->title('Berhasil')
                        ->body('Data berhasil diperbarui.')),
                // DELETE PEMBAYARAN
                DeleteAction::make()
                    ->visible(fn () =>
                        Auth::user()?->isAdmin() ?? false
                    )
                    ->before(function (
                        Pembayaran $record,
                        DeleteAction $action
                    ): void {
                        if (self::sudahDigunakanDalamPembagian($record)) {
                            Notification::make()
                                ->title('Pembayaran tidak dapat dihapus')
                                ->body('Pembayaran atau pemesanan ini sudah digunakan dalam pembagian pendapatan.')
                                ->warning()
                                ->send();

                            $action->halt();
                        }
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil Dihapus')
                            ->body('Data pembayaran berhasil dihapus.')
                    ),

                // VERIFIKASI PEMBAYARAN OTOMATIS
                Action::make('verifikasi')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->button()
                    ->size('lg')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran')
                    ->modalDescription(
                        'Pastikan bukti pembayaran dan nominal sudah sesuai sebelum melanjutkan verifikasi.'
                    )
                    ->visible(fn (Pembayaran $record) =>
                        Auth::user()?->isAdmin()
                        && $record->pemesanan?->pembayarans()
                            ->where('status_pembayaran', 'Menunggu Verifikasi')
                            ->exists()
                    )
                    ->action(function (Pembayaran $record) {
                        abort_unless(Auth::user()?->isAdmin(), 403);

                        try {
                            $pembayaran = DB::transaction(function () use ($record) {

                                $pemesanan = Pemesanan::where(
                                    'id_pemesanan',
                                    $record->id_pemesanan
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                $pembayaran = $pemesanan->pembayarans()
                                    ->where('status_pembayaran', 'Menunggu Verifikasi')
                                    ->orderByDesc('id_pembayaran')
                                    ->lockForUpdate()
                                    ->first();

                                if (! $pembayaran) {
                                    throw new \RuntimeException(
                                        'Tidak ada pembayaran yang menunggu verifikasi.'
                                    );
                                }

                                // Pemesanan Telegram yang mengirim ulang bukti
                                // setelah penolakan boleh diverifikasi kembali.
                                // Pemesanan manual yang benar-benar dibatalkan tetap ditolak.
                                if (
                                    $pemesanan->status_pemesanan === 'Dibatalkan'
                                    && $pemesanan->sumber_pemesanan !== 'Telegram'
                                ) {
                                    throw new \RuntimeException(
                                        'Pemesanan sudah dibatalkan.'
                                    );
                                }

                                $totalTagihan = (float) $pemesanan->total_biaya;

                                $totalDibayar = (float) $pemesanan
                                    ->pembayarans()
                                    ->where('status_pembayaran', 'Terverifikasi')
                                    ->sum('nominal');

                                $sisaTagihan = max(
                                    0,
                                    $totalTagihan - $totalDibayar
                                );

                                $nominal = (float) $pembayaran->nominal;

                                if ($nominal <= 0 || $nominal > $sisaTagihan) {
                                    throw new \RuntimeException(
                                        'Nominal pembayaran tidak sesuai dengan sisa tagihan Rp ' .
                                        number_format($sisaTagihan, 0, ',', '.') . '.'
                                    );
                                }

                                // Metode pembayaran sudah dicatat saat pemesanan dibuat.
                                // Salin ke pembayaran jika kolom pembayaran belum terisi.
                                $metodePembayaran = $pemesanan->metode_pembayaran;

                                if (
                                    blank($metodePembayaran)
                                    || $metodePembayaran === 'Belum Dibayar'
                                ) {
                                    $metodePembayaran = $pembayaran->metode_pembayaran;
                                }

                                $pembayaran->update([
                                    'id_user' => Auth::id(),
                                    'status_pembayaran' => 'Terverifikasi',
                                    'metode_pembayaran' => $metodePembayaran,
                                    'tanggal_bayar' => now(),
                                    'alasan_penolakan' => null,
                                    'keterangan_penolakan' => null,
                                ]);

                                $totalAkhir = (float) $pemesanan
                                    ->pembayarans()
                                    ->where('status_pembayaran', 'Terverifikasi')
                                    ->sum('nominal');

                                $pemesanan->update([
                                    'status_pemesanan' => $totalAkhir >= $totalTagihan
                                        ? 'Selesai'
                                        : 'Menunggu Pembayaran',
                                ]);

                                return $pembayaran;
                            });

                            Notification::make()
                                ->title('Pembayaran berhasil diverifikasi')
                                ->body('Status pembayaran berhasil diperbarui. ' . self::kirimNotifikasiTelegram($pembayaran))
                                ->success()
                                ->send();

                        } catch (\Throwable $e) {
                            report($e);

                            Notification::make()
                                ->title('Verifikasi gagal')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                // TOLAK PEMBAYARAN OTOMATIS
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
                                'Bukti pembayaran tidak jelas (gambar buram, terpotong, atau tidak terbaca).' => '1. Bukti pembayaran tidak jelas',
                                'Nominal pembayaran tidak sesuai dengan total tagihan.' => '2. Nominal pembayaran tidak sesuai',
                                'Bukti pembayaran palsu atau tidak valid.' => '3. Bukti pembayaran palsu atau tidak valid',
                                'Pembayaran tidak ditemukan saat dilakukan pengecekan.' => '4. Pembayaran tidak ditemukan',
                                'Status transaksi gagal atau dibatalkan.' => '5. Status transaksi gagal atau dibatalkan',
                                'Bukti pembayaran tidak sesuai dengan pesanan.' => '6. Bukti pembayaran tidak sesuai pesanan',
                                'Bukti pembayaran duplikat (sudah pernah digunakan).' => '7. Bukti pembayaran duplikat',
                                'Pembayaran dikirim ke rekening tujuan yang tidak sesuai.' => '8. Rekening tujuan tidak sesuai',
                                'Bukti pembayaran tidak lengkap (informasi transaksi tidak terlihat).' => '9. Bukti pembayaran tidak lengkap',
                                'Alasan lainnya' => '10. Alasan lainnya',
                            ])
                            ->placeholder('Pilih alasan penolakan')
                            ->required()
                            ->live(),

                        Textarea::make('keterangan_penolakan')
                            ->label('Keterangan Penolakan')
                            ->placeholder('Masukkan alasan penolakan secara lengkap...')
                            ->rows(3)
                            ->visible(fn (Get $get) =>
                                $get('alasan_penolakan') === 'Alasan lainnya'
                            )
                            ->required(fn (Get $get) =>
                                $get('alasan_penolakan') === 'Alasan lainnya'
                            ),

                    ])
                    ->visible(fn (Pembayaran $record) =>
                        Auth::user()?->isAdmin()
                        && $record->pemesanan?->pembayarans()
                            ->where('status_pembayaran', 'Menunggu Verifikasi')
                            ->exists()
                    )
                    ->action(function (array $data, Pembayaran $record) {
                        abort_unless(Auth::user()?->isAdmin(), 403);

                        try {
                            $pembayaran = DB::transaction(function () use ($data, $record) {

                                $pemesanan = Pemesanan::where(
                                    'id_pemesanan',
                                    $record->id_pemesanan
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                $pembayaran = $pemesanan->pembayarans()
                                    ->where('status_pembayaran', 'Menunggu Verifikasi')
                                    ->orderByDesc('id_pembayaran')
                                    ->lockForUpdate()
                                    ->first();

                                if (! $pembayaran) {
                                    throw new \RuntimeException(
                                        'Tidak ada pembayaran yang menunggu verifikasi.'
                                    );
                                }

                                $pembayaran->update([
                                    'id_user' => Auth::id(),
                                    'status_pembayaran' => 'Ditolak',
                                    'alasan_penolakan' => $data['alasan_penolakan'],
                                    'keterangan_penolakan' =>
                                        $data['alasan_penolakan'] === 'Alasan lainnya'
                                            ? ($data['keterangan_penolakan'] ?? null)
                                            : null,
                                ]);

                                // Penolakan pembayaran Telegram tidak membatalkan
                                // pemesanan agar wisatawan dapat mengirim ulang bukti.
                                // Untuk pemesanan manual, aturan pembatalan tetap berlaku.
                                if ($pemesanan->sumber_pemesanan === 'Telegram') {
                                    $pemesanan->update([
                                        'status_pemesanan' => 'Menunggu Pembayaran',
                                    ]);
                                } else {
                                    $pemesanan->update([
                                        'status_pemesanan' => 'Dibatalkan',
                                    ]);
                                }

                                return $pembayaran;
                            });

                            Notification::make()
                                ->title('Pembayaran berhasil ditolak')
                                ->body('Alasan penolakan berhasil disimpan. ' . self::kirimNotifikasiTelegram($pembayaran))
                                ->success()
                                ->send();

                        } catch (\Throwable $e) {
                            report($e);

                            Notification::make()
                                ->title('Gagal menolak pembayaran')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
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
                        ->visible(fn () =>
                            Auth::user()?->isAdmin() ?? false
                        )
                        ->before(function (
                            Collection $records,
                            DeleteBulkAction $action
                        ): void {
                            foreach ($records as $record) {
                                if (self::sudahDigunakanDalamPembagian($record)) {
                                    Notification::make()
                                        ->title('Penghapusan dibatalkan')
                                        ->body('Ada pembayaran atau pemesanan yang sudah digunakan dalam pembagian pendapatan. Tidak ada data yang dihapus.')
                                        ->warning()
                                        ->send();

                                    $action->halt();

                                    return;
                                }
                            }
                        }),
                ]),

            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'pemesanan-table',
            ]);
    }
}
