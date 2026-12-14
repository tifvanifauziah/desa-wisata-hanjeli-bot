<?php

namespace App\Filament\Resources\Pemesanans\Tables;

use App\Models\Pemesanan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Placeholder;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

                // 1. KONFIRMASI KUNJUNGAN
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

                // 2. TAMBAH LAYANAN SETELAH PEMESANAN
                Action::make('tambahLayanan')
                    ->label('Tambah Layanan')
                    ->icon('heroicon-o-plus-circle')
                    ->color('info')
                    ->visible(fn (Pemesanan $record): bool =>
                        Auth::user()?->isAdmin()
                        && $record->status_pemesanan !== 'Dibatalkan'
                    )
                    ->modalHeading('Tambah Layanan Tambahan')
                    ->modalDescription(
                        'Tambahkan layanan baru pada pemesanan ini. Tagihan akan dihitung ulang secara otomatis.'
                    )
                    ->modalSubmitActionLabel('Simpan Layanan')
                    ->form([
                        Repeater::make('layanan')
                            ->label('Daftar Layanan')
                            ->schema([

                                Select::make('id_layanan')
                                    ->label('Pilih Layanan')
                                    ->options(function (Pemesanan $record) {
                                        $layananTerpakai = $record
                                            ->layananTambahan()
                                            ->pluck('id_layanan')
                                            ->toArray();

                                        return Layanan::query()
                                            ->whereNotIn('id_layanan', $layananTerpakai)
                                            ->whereNotNull('harga')
                                            ->orderBy('nama_layanan')
                                            ->pluck('nama_layanan', 'id_layanan')
                                            ->toArray();
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live(),

                                TextInput::make('jumlah')
                                    ->label('Jumlah')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->live()
                                    ->visible(function (Get $get) {
                                        $layanan = Layanan::with('satuanHarga')
                                            ->find($get('id_layanan'));

                                        $satuan = strtolower(
                                            trim($layanan?->satuanHarga?->nama_satuan ?? '')
                                        );

                                        return ! str_contains($satuan, 'rombongan');
                                    }),

                                Placeholder::make('harga_satuan_preview')
                                    ->label('Harga Satuan')
                                    ->content(function (Get $get) {
                                        $layanan = Layanan::find(
                                            $get('id_layanan')
                                        );

                                        if (! $layanan) {
                                            return 'Rp 0';
                                        }

                                        return 'Rp ' . number_format(
                                            (float) $layanan->harga,
                                            0,
                                            ',',
                                            '.'
                                        );
                                    }),

                                Placeholder::make('subtotal_preview')
                                    ->label('Subtotal')
                                    ->content(function (Get $get) {
                                        $layanan = Layanan::with('satuanHarga')
                                            ->find($get('id_layanan'));

                                        if (! $layanan) {
                                            return 'Rp 0';
                                        }

                                        $satuan = strtolower(
                                            trim($layanan->satuanHarga?->nama_satuan ?? '')
                                        );

                                        $jumlah = str_contains($satuan, 'rombongan')
                                            ? 1
                                            : max(
                                                1,
                                                (int) ($get('jumlah') ?? 1)
                                            );

                                        $subtotal = (float) $layanan->harga
                                            * $jumlah;

                                        return 'Rp ' . number_format(
                                            $subtotal,
                                            0,
                                            ',',
                                            '.'
                                        );
                                    }),
                            ])
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Layanan Lain')
                            ->reorderable(false)
                            ->columns(2)
                            ->required(),
                    ])
                    ->action(function (
                        array $data,
                        Pemesanan $record
                    ): void {
                        abort_unless(Auth::user()?->isAdmin(), 403);

                        try {
                            DB::transaction(function () use ($data, $record) {
                                $pemesanan = Pemesanan::where(
                                    'id_pemesanan',
                                    $record->id_pemesanan
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                if ($pemesanan->status_pemesanan === 'Dibatalkan') {
                                    throw new \RuntimeException(
                                        'Pemesanan yang dibatalkan tidak dapat ditambahkan layanan.'
                                    );
                                }

                                $totalLayananBaru = 0;
                                $layananTerpilih = [];

                                foreach ($data['layanan'] ?? [] as $item) {
                                    $idLayanan = $item['id_layanan'] ?? null;

                                    if (! $idLayanan) {
                                        continue;
                                    }

                                    if (
                                        in_array($idLayanan, $layananTerpilih)
                                        || $pemesanan->layananTambahan()
                                            ->where('id_layanan', $idLayanan)
                                            ->exists()
                                    ) {
                                        throw ValidationException::withMessages([
                                            'data.layanan' =>
                                                'Layanan yang sama tidak boleh ditambahkan dua kali.',
                                        ]);
                                    }

                                    $layananTerpilih[] = $idLayanan;

                                    $layanan = Layanan::with('satuanHarga')
                                        ->find($idLayanan);

                                    if (! $layanan) {
                                        throw new \RuntimeException(
                                            'Data layanan tidak ditemukan.'
                                        );
                                    }

                                    $satuan = strtolower(
                                        trim($layanan->satuanHarga?->nama_satuan ?? '')
                                    );

                                    $jumlah = str_contains($satuan, 'rombongan')
                                        ? 1
                                        : (int) ($item['jumlah'] ?? 0);

                                    if ($jumlah < 1) {
                                        throw new \RuntimeException(
                                            'Jumlah layanan harus minimal 1.'
                                        );
                                    }

                                    $hargaSatuan = (float) $layanan->harga;
                                    $subtotal = $hargaSatuan * $jumlah;

                                    $pemesanan->layananTambahan()->create([
                                        'id_layanan' => $layanan->id_layanan,
                                        'jumlah' => $jumlah,
                                        'harga_satuan' => $hargaSatuan,
                                        'subtotal' => $subtotal,
                                    ]);

                                    $totalLayananBaru += $subtotal;
                                }

                                if ($totalLayananBaru <= 0) {
                                    throw new \RuntimeException(
                                        'Pilih minimal satu layanan tambahan.'
                                    );
                                }

                                // Hitung ulang seluruh tagihan.
                                $totalTagihan = $pemesanan->total_harga_paket
                                    + (float) $pemesanan->layananTambahan()
                                        ->sum('subtotal');

                                $pemesanan->update([
                                    'total_biaya' => $totalTagihan,
                                ]);

                                // Hanya pembayaran terverifikasi yang mengurangi tagihan.
                                $totalTerbayar = (float) $pemesanan->pembayarans()
                                    ->where('status_pembayaran', 'Terverifikasi')
                                    ->sum('nominal');

                                $sisaTagihan = max(
                                    0,
                                    $totalTagihan - $totalTerbayar
                                );

                                // Buat transaksi baru khusus untuk biaya layanan tambahan.
                                // Transaksi ini langsung menunggu verifikasi Admin,
                                // sama seperti pemesanan manual yang dibuat Admin.
                                if ($totalLayananBaru > 0) {
                                    Pembayaran::create([
                                        'id_pemesanan' => $pemesanan->id_pemesanan,
                                        'id_user' => Auth::id(),
                                        'tanggal_bayar' => now(),
                                        'status_pembayaran' => 'Menunggu Verifikasi',
                                        'metode_pembayaran' => 'Belum Dibayar',
                                        'nominal' => $totalLayananBaru,
                                        'bukti_pembayaran' => null,
                                        'alasan_penolakan' => null,
                                        'keterangan_penolakan' => null,
                                    ]);
                                }

                                // Status pemesanan tetap menunggu pembayaran jika tagihan belum lunas.
                                if ($totalTerbayar < $totalTagihan) {
                                    $pemesanan->update([
                                        'status_pemesanan' => 'Menunggu Pembayaran',
                                    ]);
                                }
                            });

                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Gagal menambahkan layanan')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Layanan berhasil ditambahkan')
                            ->body('Total tagihan dan sisa pembayaran berhasil diperbarui.')
                            ->success()
                            ->send();
                    }),

                // 3. DOWNLOAD PDF
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (Pemesanan $record) => route(
                        'pemesanan.pdf',
                        ['id' => $record->id_pemesanan]
                    ))
                    ->openUrlInNewTab(),

                // 4. VIEW
                ViewAction::make()
                    ->label('View')
                    ->color('info')
                    ->schema([
                        Section::make('Informasi Pemesanan')
                            ->schema([
                                TextEntry::make('id_pemesanan')
                                    ->label('ID Pemesanan'),

                                TextEntry::make('wisatawan.nama')
                                    ->label('Nama Pemesan')
                                    ->placeholder('-'),

                                TextEntry::make('nama_rombongan')
                                    ->label('Nama Rombongan')
                                    ->placeholder('-'),

                                TextEntry::make('paketWisata.nama_paket')
                                    ->label('Paket Wisata')
                                    ->placeholder('-'),

                                TextEntry::make('jumlah_wisatawan')
                                    ->label('Jumlah Wisatawan')
                                    ->suffix(' orang'),

                                TextEntry::make('jadwalKunjungan.tanggal')
                                    ->label('Tanggal Kunjungan')
                                    ->date('d M Y')
                                    ->placeholder('-'),

                                TextEntry::make('tanggal_pesan')
                                    ->label('Tanggal Pemesanan')
                                    ->date('d M Y')
                                    ->placeholder('-'),

                                TextEntry::make('total_harga_paket')
                                    ->label('Total Harga Paket')
                                    ->state(function (Pemesanan $record): string {
                                        $total = (float) ($record->paketWisata?->harga ?? 0)
                                            * (int) $record->jumlah_wisatawan;

                                        return 'Rp ' . number_format($total, 0, ',', '.');
                                    }),

                                TextEntry::make('status_pemesanan')
                                    ->label('Status Pemesanan')
                                    ->badge(),

                                TextEntry::make('status_kunjungan')
                                    ->label('Status Kunjungan')
                                    ->formatStateUsing(
                                        fn ($state) => $state ?? 'Belum Terlaksana'
                                    )
                                    ->badge(),
                            ])
                            ->columns(2),

                        Section::make('Layanan Tambahan')
                            ->description('Daftar layanan tambahan yang telah ditambahkan pada pemesanan.')
                            ->schema([
                                TextEntry::make('daftar_layanan')
                                    ->label('Daftar Layanan')
                                    ->state(function (Pemesanan $record): string {
                                        $items = $record->layananTambahan()
                                            ->with('layanan')
                                            ->get();

                                        if ($items->isEmpty()) {
                                            return 'Tidak ada layanan tambahan.';
                                        }

                                        return $items->map(function ($item): string {
                                            $nama = $item->layanan?->nama_layanan ?? 'Layanan';
                                            $jumlah = (int) $item->jumlah;
                                            $harga = number_format(
                                                (float) $item->harga_satuan,
                                                0,
                                                ',',
                                                '.'
                                            );
                                            $subtotal = number_format(
                                                (float) $item->subtotal,
                                                0,
                                                ',',
                                                '.'
                                            );

                                            return "{$nama} ({$jumlah} x Rp {$harga}) = Rp {$subtotal}";
                                        })->implode("\n");
                                    })
                                    ->columnSpanFull(),

                                TextEntry::make('total_layanan')
                                    ->label('Total Layanan Tambahan')
                                    ->state(function (Pemesanan $record): string {
                                        $total = (float) $record->layananTambahan()
                                            ->sum('subtotal');

                                        return 'Rp ' . number_format($total, 0, ',', '.');
                                    }),

                                TextEntry::make('total_tagihan')
                                    ->label('Total Tagihan')
                                    ->weight('bold')
                                    ->state(function (Pemesanan $record): string {
                                        $totalPaket = (float) ($record->paketWisata?->harga ?? 0)
                                            * (int) $record->jumlah_wisatawan;
                                        $totalLayanan = (float) $record->layananTambahan()
                                            ->sum('subtotal');

                                        return 'Rp ' . number_format(
                                            $totalPaket + $totalLayanan,
                                            0,
                                            ',',
                                            '.'
                                        );
                                    }),
                            ])
                            ->columns(2),
                    ]),

                // 5. EDIT
                EditAction::make(),

                // 6. DELETE
                DeleteAction::make(),
            ])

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

            ->extraAttributes([
                'class' => 'pemesanan-table',
            ]);
    }
}
