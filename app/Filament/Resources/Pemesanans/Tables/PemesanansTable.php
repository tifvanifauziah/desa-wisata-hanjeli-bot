<?php

namespace App\Filament\Resources\Pemesanans\Tables;

use App\Models\Pemesanan;
use App\Models\PaketWisata;
use App\Models\JadwalKunjungan;
use App\Models\Wisatawan;
use Carbon\Carbon;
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
use Illuminate\Support\Collection;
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
                    ->label('No.')
                    ->sortable()
                    ->rowIndex(),

                TextColumn::make('wisatawan.nama')
                    ->label('Nama Pemesanan')
                    ->searchable(),

                TextColumn::make('nama_rombongan')
                    ->label('Nama Rombongan')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn (?string $state): ?string =>
                        filled($state) && mb_strlen($state) > 30 ? $state : null
                    ),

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

                // 2. DOWNLOAD PDF
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (Pemesanan $record) => route(
                        'pemesanan.pdf',
                        ['id' => $record->id_pemesanan]
                    ))
                    ->openUrlInNewTab(),

                // 3. VIEW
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

                // 4. EDIT
                EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, Pemesanan $record): array {
                        // Field tanggal_mulai adalah field virtual, sehingga nilainya
                        // harus diisi dari relasi jadwal saat modal Edit dibuka.
                        $tanggalMulai = $record->jadwalKunjungan?->tanggal;

                        if (! $tanggalMulai) {
                            $tanggalMulai = $record->jadwals()
                                ->orderBy('tanggal')
                                ->value('tanggal');
                        }

                        $data['tanggal_mulai'] = $tanggalMulai
                            ? Carbon::parse($tanggalMulai)->toDateString()
                            : null;

                        $data['wisatawan_baru'] = false;
                        $data['nama_wisatawan_baru'] = null;
                        $data['no_telp_wisatawan_baru'] = null;

                        // Repeater layanan bukan relasi langsung pada model Pemesanan.
                        // Siapkan state kosong agar admin bisa menambahkan layanan baru
                        // langsung dari modal Edit. Layanan lama tetap tersimpan di tabel
                        // layanan_tambahan dan tidak dihapus ketika Edit disimpan.
                        $data['layanan'] = [];

                        // Metode pembayaran awal tidak diedit dari modal ini.
                        unset($data['metode_pembayaran']);

                        return $data;
                    })
                    ->using(function (Pemesanan $record, array $data): Pemesanan {
                        return DB::transaction(function () use ($record, $data): Pemesanan {
                            $pemesanan = Pemesanan::query()
                                ->where('id_pemesanan', $record->id_pemesanan)
                                ->lockForUpdate()
                                ->firstOrFail();

                            $layananInput = $data['layanan'] ?? [];
                            $jumlahLama = (int) $pemesanan->jumlah_wisatawan;
                            $jumlahBaru = (int) ($data['jumlah_wisatawan'] ?? $jumlahLama);

                            if ($jumlahBaru < 1) {
                                throw new \RuntimeException(
                                    'Jumlah wisatawan minimal 1 orang.'
                                );
                            }

                            // Pengurangan jumlah wisatawan tidak dilakukan melalui Edit,
                            // agar tagihan dan pembayaran yang sudah tercatat tidak berubah sepihak.
                            if ($jumlahBaru < $jumlahLama) {
                                throw new \RuntimeException(
                                    'Jumlah wisatawan tidak dapat dikurangi melalui Edit. Hubungi admin untuk penyesuaian tagihan.'
                                );
                            }

                            // Simpan atau pilih data wisatawan.
                            if ((bool) ($data['wisatawan_baru'] ?? false)) {
                                $namaWisatawan = trim((string) ($data['nama_wisatawan_baru'] ?? ''));
                                $noTelp = trim((string) ($data['no_telp_wisatawan_baru'] ?? ''));

                                if ($namaWisatawan === '') {
                                    throw new \RuntimeException(
                                        'Nama wisatawan baru wajib diisi.'
                                    );
                                }

                                $wisatawan = Wisatawan::create([
                                    'nama' => $namaWisatawan,
                                    'no_telp' => $noTelp ?: null,
                                ]);

                                $data['id_wisatawan'] = $wisatawan->id_wisatawan;
                            }

                            // Ambil paket yang akan digunakan.
                            $idPaket = $data['id_paket'] ?? $pemesanan->id_paket;
                            $paket = PaketWisata::find($idPaket);

                            if (! $paket) {
                                throw new \RuntimeException(
                                    'Paket wisata tidak ditemukan.'
                                );
                            }

                            // Tentukan jadwal untuk seluruh durasi paket.
                            $tanggalMulai = $data['tanggal_mulai'] ?? null;

                            if (! $tanggalMulai) {
                                throw new \RuntimeException(
                                    'Tanggal mulai kunjungan wajib dipilih.'
                                );
                            }

                            $tanggalMulai = Carbon::parse($tanggalMulai)->startOfDay();
                            $durasi = max(1, (int) $paket->durasi);
                            $jadwalIds = [];
                            $jadwalMulai = null;

                            for ($i = 0; $i < $durasi; $i++) {
                                $tanggal = $tanggalMulai->copy()->addDays($i)->toDateString();

                                $jadwal = JadwalKunjungan::query()
                                    ->whereDate('tanggal', $tanggal)
                                    ->lockForUpdate()
                                    ->first();

                                if (! $jadwal) {
                                    throw new \RuntimeException(
                                        'Jadwal kunjungan tanggal ' .
                                        Carbon::parse($tanggal)->format('d-m-Y') .
                                        ' belum tersedia.'
                                    );
                                }

                                if ($jadwal->status_jadwal === 'Ditutup') {
                                    throw new \RuntimeException(
                                        'Jadwal tanggal ' .
                                        Carbon::parse($tanggal)->format('d-m-Y') .
                                        ' sedang ditutup.'
                                    );
                                }

                                // Hitung kuota tanpa menghitung pemesanan yang sedang diedit.
                                $jumlahTerpesan = Pemesanan::query()
                                    ->where('id_pemesanan', '!=', $pemesanan->id_pemesanan)
                                    ->where('status_pemesanan', '!=', 'Dibatalkan')
                                    ->where(function ($query) use ($jadwal) {
                                        $query->where('id_jadwal', $jadwal->id_jadwal)
                                            ->orWhereHas('jadwals', function ($subQuery) use ($jadwal) {
                                                $subQuery->where(
                                                    'jadwal_kunjungan.id_jadwal',
                                                    $jadwal->id_jadwal
                                                );
                                            });
                                    })
                                    ->sum('jumlah_wisatawan');

                                $sisaKuota = (int) $jadwal->kuota - (int) $jumlahTerpesan;

                                if ($sisaKuota < $jumlahBaru) {
                                    throw new \RuntimeException(
                                        'Kuota tanggal ' .
                                        Carbon::parse($tanggal)->format('d-m-Y') .
                                        ' tidak mencukupi. Sisa kuota ' .
                                        max(0, $sisaKuota) .
                                        ' orang, sedangkan pemesanan membutuhkan ' .
                                        $jumlahBaru . ' orang.'
                                    );
                                }

                                $jadwalIds[] = $jadwal->id_jadwal;

                                if ($i === 0) {
                                    $jadwalMulai = $jadwal;
                                }
                            }

                            // Simpan hanya kolom yang memang milik tabel pemesanans.
                            unset(
                                $data['tanggal_mulai'],
                                $data['wisatawan_baru'],
                                $data['nama_wisatawan_baru'],
                                $data['no_telp_wisatawan_baru'],
                                $data['layanan'],
                                $data['metode_pembayaran']
                            );

                            $data['id_jadwal'] = $jadwalMulai->id_jadwal;
                            $data['id_paket'] = $paket->id_paket;

                            $pemesanan->fill($data);
                            $pemesanan->save();

                            // Sinkronkan seluruh tanggal pada paket (termasuk paket 2/3 hari).
                            $pemesanan->jadwals()->sync($jadwalIds);

                            // Simpan layanan tambahan yang diinput melalui modal Edit.
                            $adaLayananBaru = false;

                            foreach ($layananInput as $item) {
                                $idLayanan = $item['id_layanan'] ?? null;

                                if (! $idLayanan) {
                                    continue;
                                }

                                if ($pemesanan->layananTambahan()
                                    ->where('id_layanan', $idLayanan)
                                    ->exists()) {
                                    throw ValidationException::withMessages([
                                        'data.layanan' => 'Layanan yang sama sudah ada pada pemesanan ini.',
                                    ]);
                                }

                                $layanan = Layanan::with('satuanHarga')->find($idLayanan);

                                if (! $layanan) {
                                    throw new \RuntimeException('Data layanan tidak ditemukan.');
                                }

                                $satuan = strtolower(trim($layanan->satuanHarga?->nama_satuan ?? ''));
                                $jumlah = str_contains($satuan, 'rombongan')
                                    ? 1
                                    : (int) ($item['jumlah'] ?? 0);

                                if ($jumlah < 1) {
                                    throw new \RuntimeException('Jumlah layanan harus minimal 1.');
                                }

                                $hargaSatuan = (float) $layanan->harga;

                                $pemesanan->layananTambahan()->create([
                                    'id_layanan' => $layanan->id_layanan,
                                    'jumlah' => $jumlah,
                                    'harga_satuan' => $hargaSatuan,
                                    'subtotal' => $hargaSatuan * $jumlah,
                                ]);

                                $adaLayananBaru = true;
                            }

                            // Hitung ulang total tagihan dari harga paket dan seluruh layanan.
                            $totalHargaPaket = (float) $paket->harga * $jumlahBaru;
                            $totalHargaLayanan = (float) $pemesanan->layananTambahan()->sum('subtotal');
                            $totalTagihan = $totalHargaPaket + $totalHargaLayanan;

                            $pemesanan->update([
                                'total_biaya' => $totalTagihan,
                            ]);

                            // Jika jumlah wisatawan atau layanan bertambah, buat tagihan
                            // sebesar sisa yang belum dibayar, bukan hanya nominal tambahannya.
                            $jumlahWisatawanBertambah = $jumlahBaru > $jumlahLama;
                            if ($jumlahWisatawanBertambah || $adaLayananBaru) {
                                $totalTerbayar = (float) $pemesanan->pembayarans()
                                    ->where('status_pembayaran', 'Terverifikasi')
                                    ->sum('nominal');

                                $sisaTagihan = max(0, $totalTagihan - $totalTerbayar);

                                if ($sisaTagihan > 0) {
                                    $pemesanan->update([
                                        'status_pemesanan' => 'Menunggu Pembayaran',
                                    ]);

                                    // Perbarui tagihan otomatis yang belum memiliki bukti bayar
                                    // agar tidak membuat tagihan ganda.
                                    $pembayaranBelumDibayar = $pemesanan->pembayarans()
                                        ->where('status_pembayaran', 'Menunggu Verifikasi')
                                        ->where('metode_pembayaran', 'Belum Dibayar')
                                        ->whereNull('bukti_pembayaran')
                                        ->latest('id_pembayaran')
                                        ->first();

                                    if ($pembayaranBelumDibayar) {
                                        $pembayaranBelumDibayar->update([
                                            'nominal' => $sisaTagihan,
                                            'tanggal_bayar' => now(),
                                        ]);
                                    } else {
                                        Pembayaran::create([
                                            'id_pemesanan' => $pemesanan->id_pemesanan,
                                            'id_user' => Auth::id(),
                                            'tanggal_bayar' => now(),
                                            'status_pembayaran' => 'Menunggu Verifikasi',
                                            'metode_pembayaran' => 'Belum Dibayar',
                                            'nominal' => $sisaTagihan,
                                            'bukti_pembayaran' => null,
                                            'alasan_penolakan' => null,
                                            'keterangan_penolakan' => null,
                                        ]);
                                    }
                                }
                            }

                            return $pemesanan->refresh();
                        });
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                // 5. DELETE
                DeleteAction::make()
                    ->before(function (
                        Pemesanan $record,
                        DeleteAction $action
                    ): void {
                        $sudahDigunakan = DB::table('detail_pembagian_pendapatan')
                            ->where('id_pemesanan', $record->id_pemesanan)
                            ->exists();

                        if ($sudahDigunakan) {
                            Notification::make()
                                ->title('Pemesanan tidak dapat dihapus')
                                ->body('Pemesanan ini sudah digunakan dalam pembagian pendapatan.')
                                ->warning()
                                ->send();

                            $action->halt();
                        }
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil Dihapus')
                            ->body('Data pemesanan berhasil dihapus.')
                    ),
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
                    DeleteBulkAction::make()
                        ->before(function (
                            Collection $records,
                            DeleteBulkAction $action
                        ): void {
                            foreach ($records as $record) {
                                $sudahDigunakan = DB::table('detail_pembagian_pendapatan')
                                    ->where('id_pemesanan', $record->id_pemesanan)
                                    ->exists();

                                if ($sudahDigunakan) {
                                    Notification::make()
                                        ->title('Penghapusan dibatalkan')
                                        ->body('Terdapat pemesanan yang sudah digunakan dalam pembagian pendapatan. Tidak ada data yang dihapus.')
                                        ->warning()
                                        ->send();

                                    $action->halt();

                                    return;
                                }
                            }
                        }),
                ]),
            ])

            ->extraAttributes([
                'class' => 'pemesanan-table',
            ]);
    }
}
