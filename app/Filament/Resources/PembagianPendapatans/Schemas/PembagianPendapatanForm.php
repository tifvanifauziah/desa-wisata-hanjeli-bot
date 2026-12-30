<?php

namespace App\Filament\Resources\PembagianPendapatans\Schemas;

use App\Models\PembagianPendapatan;
use App\Models\Pembayaran;
use App\Models\PihakPenerima;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class PembagianPendapatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Pembagian Pendapatan')
                ->schema([

                    Hidden::make('id_user')
                        ->default(fn () => Auth::id()),

                    Hidden::make('periode'),

                    Grid::make(2)
                        ->schema([

                            Select::make('bulan')
                                ->label('Bulan')
                                ->afterStateHydrated(function (Set $set, $record): void {
                                    if ($record?->periode) {
                                        $set('bulan', substr($record->periode, 5, 2));
                                    }
                                })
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
                                ->native(false)
                                ->searchable()
                                ->live()
                                ->required()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('id_pembayaran', null);
                                    $set('kelompokPemesanan', []);
                                    $set('total_pendapatan', 0);
                                    $set('periode', null);
                                }),

                            TextInput::make('tahun')
                                ->label('Tahun')
                                ->afterStateHydrated(function (Set $set, $record): void {
                                    if ($record?->periode) {
                                        $set('tahun', substr($record->periode, 0, 4));
                                    }
                                })
                                ->numeric()
                                ->placeholder('Contoh: 2026')
                                ->minValue(2000)
                                ->maxValue(2100)
                                ->live()
                                ->required()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('id_pembayaran', null);
                                    $set('kelompokPemesanan', []);
                                    $set('total_pendapatan', 0);
                                    $set('periode', null);
                                }),

                            Select::make('id_pembayaran')
                                ->label('Pilih Pembayaran')
                                ->afterStateHydrated(function (Set $set, $record): void {
                                    if ($record?->id_pembayaran) {
                                        $set('id_pembayaran', $record->id_pembayaran);
                                    }
                                })
                                ->searchable()
                                ->native(false)
                                ->live()
                                ->required()
                                ->options(fn (Get $get) =>
                                    self::getPembayaranOptions(
                                        $get('bulan'),
                                        $get('tahun')
                                    )
                                )
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    self::loadPembayaran(
                                        $set,
                                        $state ? (int) $state : null,
                                        $get('bulan'),
                                        $get('tahun')
                                    );
                                }),

                            TextInput::make('total_pendapatan')
                                ->label('Total Pendapatan')
                                ->afterStateHydrated(function (Set $set, $record): void {
                                    if ($record) {
                                        $set('total_pendapatan', number_format(
                                            (float) $record->total_pendapatan,
                                            0,
                                            ',',
                                            '.'
                                        ));
                                    }
                                })
                                ->prefix('Rp')
                                ->readOnly()
                                ->dehydrated(false)
                                ->required(),

                        ])
                        ->columnSpanFull(),

                    DatePicker::make('tanggal_perhitungan')
                        ->label('Tanggal Perhitungan')
                        ->default(now())
                        ->required()
                        ->columnSpanFull(),

                ])
                ->columns(1)
                ->columnSpanFull(),

            Section::make('Ringkasan Alokasi Pendapatan')
                ->description(
                    'Total alokasi dan sisa pendapatan diperbarui otomatis.'
                )
                ->columns(2)
                ->schema([

                    Placeholder::make('total_alokasi')
                        ->label('Total Alokasi')
                        ->content(function (Get $get): string {
                            return 'Rp ' . number_format(
                                self::hitungTotalAlokasi(
                                    $get('kelompokPemesanan')
                                ),
                                0,
                                ',',
                                '.'
                            );
                        }),

                    Placeholder::make('sisa_alokasi')
                        ->label('Sisa Alokasi')
                        ->content(function (Get $get): string {
                            $pendapatan = self::parseNominal(
                                $get('total_pendapatan')
                            );

                            $alokasi = self::hitungTotalAlokasi(
                                $get('kelompokPemesanan')
                            );

                            return 'Rp ' . number_format(
                                $pendapatan - $alokasi,
                                0,
                                ',',
                                '.'
                            );
                        }),

                ])
                ->columnSpanFull(),

            Section::make('Informasi Pemesanan')
                ->schema([

                    Repeater::make('kelompokPemesanan')
                        ->label('Daftar Pemesanan')
                        // Saat form Edit dibuka, bentuk ulang data repeater dari
                        // detail_pembagian_pendapatan yang sudah tersimpan.
                        ->afterStateHydrated(function (Repeater $component, $state, $record): void {
                            if (! $record) {
                                return;
                            }

                            $record->loadMissing([
                                'detailPembagianPendapatan.pemesanan.wisatawan',
                                'detailPembagianPendapatan.pemesanan.jadwalKunjungan',
                                'detailPembagianPendapatan.pemesanan.paketWisata',
                                'detailPembagianPendapatan.layanan',
                            ]);

                            $details = $record->detailPembagianPendapatan;

                            if ($details->isEmpty()) {
                                return;
                            }

                            // Satu laporan hanya berisi satu pemesanan.
                            $idPemesanan = $details->first()->id_pemesanan;

                            // Data lama yang id_pemesanan-nya NULL dicoba ditelusuri
                            // melalui pembayaran yang terhubung ke laporan utama.
                            $pemesanan = $details->first()->pemesanan;

                            if (! $pemesanan && $record->id_pembayaran) {
                                $pembayaran = Pembayaran::query()
                                    ->with([
                                        'pemesanan.wisatawan',
                                        'pemesanan.jadwalKunjungan',
                                        'pemesanan.paketWisata',
                                        'pemesanan.layananTambahan.layanan',
                                    ])
                                    ->find($record->id_pembayaran);

                                $pemesanan = $pembayaran?->pemesanan;
                                $idPemesanan = $pemesanan?->id_pemesanan;
                            }

                            $firstDetail = $details->first();
                            $pemesanan = $pemesanan ?: $firstDetail?->pemesanan;

                            $layananPaket = $details
                                ->filter(fn ($detail) => empty($detail->id_layanan_tambahan))
                                ->groupBy('id_layanan')
                                ->map(function ($rows) {
                                    $first = $rows->first();

                                    return [
                                        'id_layanan' => $first->id_layanan,
                                        'nama_layanan' => preg_replace('/\\s*\\(Tambahan\\)$/', '', (string) $first->nama_layanan),
                                        'penerima' => $rows->map(fn ($detail) => [
                                            'id_pihak_penerima' => $detail->id_pihak_penerima,
                                            'nominal_bagian' => number_format((float) $detail->nominal_bagian, 0, ',', '.'),
                                        ])->values()->all(),
                                    ];
                                })
                                ->values()
                                ->all();

                            $layananTambahan = $details
                                ->filter(fn ($detail) => ! empty($detail->id_layanan_tambahan))
                                ->groupBy('id_layanan_tambahan')
                                ->map(function ($rows) use ($pemesanan) {
                                    $first = $rows->first();

                                    $tambahan = $pemesanan?->layananTambahan
                                        ?->firstWhere('id_layanan_tambahan', $first->id_layanan_tambahan);

                                    return [
                                        'id_layanan_tambahan' => $first->id_layanan_tambahan,
                                        'id_layanan' => $first->id_layanan,
                                        'nama_layanan' => preg_replace('/\\s*\\(Tambahan\\)$/', '', (string) $first->nama_layanan),
                                        'jumlah' => $tambahan?->jumlah ?? 1,
                                        'penerima' => $rows->map(fn ($detail) => [
                                            'id_pihak_penerima' => $detail->id_pihak_penerima,
                                            'nominal_bagian' => number_format((float) $detail->nominal_bagian, 0, ',', '.'),
                                        ])->values()->all(),
                                    ];
                                })
                                ->values()
                                ->all();

                            $tanggal = $pemesanan?->jadwalKunjungan?->tanggal;

                            $component->state([[
                                'id_pemesanan' => $idPemesanan,
                                'nomor_pemesanan' => $idPemesanan,
                                'nama_wisatawan' => $pemesanan?->wisatawan?->nama ?? '-',
                                'nama_rombongan' => $pemesanan?->nama_rombongan ?? '-',
                                'tanggal_kunjungan' => $tanggal
                                    ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y')
                                    : '-',
                                'nama_paket' => $pemesanan?->paketWisata?->nama_paket ?? '-',
                                'total' => number_format((float) $record->total_pendapatan, 0, ',', '.'),
                                'layanan' => $layananPaket,
                                'layananTambahan' => $layananTambahan,
                            ]]);
                        })
                        ->schema([

                            Hidden::make('id_pemesanan')
                                ->required(),

                            Section::make('Informasi Pemesanan')
                                ->columns(2)
                                ->schema([

                                    TextInput::make('nomor_pemesanan')
                                        ->label('ID Pemesanan')
                                        ->readOnly()
                                        ->dehydrated(false),

                                    TextInput::make('nama_wisatawan')
                                        ->label('Nama Wisatawan')
                                        ->readOnly()
                                        ->dehydrated(false),

                                    TextInput::make('nama_rombongan')
                                        ->label('Nama Rombongan')
                                        ->readOnly()
                                        ->dehydrated(false),

                                    TextInput::make('tanggal_kunjungan')
                                        ->label('Tanggal Kunjungan')
                                        ->readOnly()
                                        ->dehydrated(false),

                                    TextInput::make('nama_paket')
                                        ->label('Paket Wisata')
                                        ->readOnly()
                                        ->dehydrated(false),

                                    TextInput::make('total')
                                        ->label('Total')
                                        ->prefix('Rp')
                                        ->readOnly()
                                        ->dehydrated(false),

                                ]),

                            Section::make('Pembagian Pendapatan Paket')
                                ->description(
                                    'Pilih pihak penerima untuk setiap layanan paket.'
                                )
                                ->schema([

                                    Repeater::make('layanan')
                                        ->label('Rincian Layanan Paket')
                                        ->schema([

                                            Hidden::make('id_layanan')
                                                ->required(),

                                            TextInput::make('nama_layanan')
                                                ->label('Nama Layanan')
                                                ->readOnly(),

                                            Repeater::make('penerima')
                                                ->label('Daftar Penerima')
                                                ->schema([

                                                    Select::make('id_pihak_penerima')
                                                        ->label('Pihak Penerima')
                                                        ->options(fn () =>
                                                            self::getPihakPenerimaOptions()
                                                        )
                                                        ->searchable()
                                                        ->native(false)
                                                        ->required()
                                                        ->live()
                                                        ->columnSpan(2),

                                                    TextInput::make('nominal_bagian')
                                                        ->label('Nominal Pembagian')
                                                        ->prefix('Rp')
                                                        ->mask(RawJs::make(
                                                            '$money($input, \',\', \'.\', 0)'
                                                        ))
                                                        ->dehydrateStateUsing(fn ($state) =>
                                                            preg_replace(
                                                                '/\D/',
                                                                '',
                                                                (string) $state
                                                            )
                                                        )
                                                        ->extraInputAttributes([
                                                            'inputmode' => 'numeric',
                                                        ])
                                                        ->live(debounce: 500)
                                                        ->required()
                                                        ->columnSpan(2),

                                                ])
                                                ->columns(4)
                                                ->defaultItems(0)
                                                ->addActionLabel('Tambah Penerima')
                                                ->addable()
                                                ->deletable()
                                                ->reorderable(false)
                                                ->columnSpanFull(),

                                        ])
                                        ->columns(1)
                                        ->defaultItems(0)
                                        ->addable(false)
                                        ->deletable(false)
                                        ->reorderable(false)
                                        ->columnSpanFull(),

                                ])
                                ->columnSpanFull(),

                            Section::make('Pembagian Pendapatan Layanan Tambahan')
                                ->description(
                                    'Pilih pihak penerima untuk setiap layanan tambahan.'
                                )
                                ->visible(fn (Get $get) =>
                                    ! empty($get('layananTambahan'))
                                )
                                ->schema([

                                    Repeater::make('layananTambahan')
                                        ->label('Rincian Layanan Tambahan')
                                        ->schema([

                                            Hidden::make('id_layanan_tambahan')
                                                ->required(),

                                            Hidden::make('id_layanan')
                                                ->required(),

                                            TextInput::make('nama_layanan')
                                                ->label('Nama Layanan')
                                                ->readOnly(),

                                            TextInput::make('jumlah')
                                                ->label('Jumlah')
                                                ->numeric()
                                                ->readOnly()
                                                ->dehydrated(false),

                                            Repeater::make('penerima')
                                                ->label('Daftar Penerima')
                                                ->schema([

                                                    Select::make('id_pihak_penerima')
                                                        ->label('Pihak Penerima')
                                                        ->options(fn () =>
                                                            self::getPihakPenerimaOptions()
                                                        )
                                                        ->searchable()
                                                        ->native(false)
                                                        ->required()
                                                        ->live()
                                                        ->columnSpan(2),

                                                    TextInput::make('nominal_bagian')
                                                        ->label('Nominal Pembagian')
                                                        ->prefix('Rp')
                                                        ->mask(RawJs::make(
                                                            '$money($input, \',\', \'.\', 0)'
                                                        ))
                                                        ->dehydrateStateUsing(fn ($state) =>
                                                            preg_replace(
                                                                '/\D/',
                                                                '',
                                                                (string) $state
                                                            )
                                                        )
                                                        ->extraInputAttributes([
                                                            'inputmode' => 'numeric',
                                                        ])
                                                        ->live(debounce: 500)
                                                        ->required()
                                                        ->columnSpan(2),

                                                ])
                                                ->columns(4)
                                                ->defaultItems(0)
                                                ->addActionLabel('Tambah Penerima')
                                                ->addable()
                                                ->deletable()
                                                ->reorderable(false)
                                                ->columnSpanFull(),

                                        ])
                                        ->columns(2)
                                        ->defaultItems(0)
                                        ->addable(false)
                                        ->deletable(false)
                                        ->reorderable(false)
                                        ->columnSpanFull(),

                                ])
                                ->columnSpanFull(),

                        ])
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->columnSpanFull(),

                ])
                ->columnSpanFull(),

            Section::make('Rekapitulasi Pihak Penerima')
                ->description(
                    'Total nominal setiap penerima dijumlahkan dari seluruh layanan.'
                )
                ->schema([

                    Placeholder::make('rekap_pihak_penerima')
                        ->label('')
                        ->content(function (Get $get): HtmlString {

                            $kelompok = $get('kelompokPemesanan') ?? [];
                            $rekap = [];

                            foreach ($kelompok as $pemesanan) {
                                foreach (['layanan', 'layananTambahan'] as $jenis) {
                                    foreach (($pemesanan[$jenis] ?? []) as $layanan) {
                                        foreach (($layanan['penerima'] ?? []) as $penerima) {

                                            $idPihak = $penerima['id_pihak_penerima'] ?? null;

                                            if (! $idPihak) {
                                                continue;
                                            }

                                            $pihak = PihakPenerima::query()
                                                ->with('jenisPihak')
                                                ->find($idPihak);

                                            if (! $pihak) {
                                                continue;
                                            }

                                            $nominal = self::parseNominal(
                                                $penerima['nominal_bagian'] ?? 0
                                            );

                                            if (! isset($rekap[$idPihak])) {
                                                $rekap[$idPihak] = [
                                                    'nama_pihak' => $pihak->nama_pihak,
                                                    'jenis_pihak' => $pihak->jenisPihak?->nama_jenis_pihak ?? '-',
                                                    'total' => 0,
                                                ];
                                            }

                                            $rekap[$idPihak]['total'] += $nominal;
                                        }
                                    }
                                }
                            }

                            if (empty($rekap)) {
                                return new HtmlString(
                                    '<div style="padding: 12px; color: #6b7280;">
                                        Belum ada penerima dan nominal pembagian yang diisi.
                                    </div>'
                                );
                            }

                            $html = '
                                <div style="width:100%; overflow-x:auto;">
                                    <table style="width:100%; border-collapse:collapse; font-size:14px;">
                                        <thead>
                                            <tr style="background:#f3f4f6; border-bottom:1px solid #d1d5db;">
                                                <th style="padding:12px; text-align:left;">No.</th>
                                                <th style="padding:12px; text-align:left;">Pihak Penerima</th>
                                                <th style="padding:12px; text-align:left;">Jenis Pihak</th>
                                                <th style="padding:12px; text-align:right;">Total Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            ';

                            $nomor = 1;
                            $totalKeseluruhan = 0;

                            foreach ($rekap as $data) {
                                $totalKeseluruhan += $data['total'];

                                $html .= '
                                    <tr style="border-bottom:1px solid #e5e7eb;">
                                        <td style="padding:12px;">' . $nomor++ . '</td>
                                        <td style="padding:12px;">' . e($data['nama_pihak']) . '</td>
                                        <td style="padding:12px;">' . e($data['jenis_pihak']) . '</td>
                                        <td style="padding:12px; text-align:right;">
                                            Rp ' . number_format($data['total'], 0, ',', '.') . '
                                        </td>
                                    </tr>
                                ';
                            }

                            $html .= '
                                        </tbody>
                                        <tfoot>
                                            <tr style="background:#f3f4f6; font-weight:bold;">
                                                <td colspan="3" style="padding:12px;">Total Keseluruhan</td>
                                                <td style="padding:12px; text-align:right;">
                                                    Rp ' . number_format($totalKeseluruhan, 0, ',', '.') . '
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            ';

                            return new HtmlString($html);
                        }),

                ])
                ->columnSpanFull(),

        ]);
    }

    private static function getPihakPenerimaOptions(): array
    {
        return PihakPenerima::query()
            ->with('jenisPihak')
            ->orderBy('nama_pihak')
            ->get()
            ->mapWithKeys(fn ($pihak) => [
                $pihak->id_pihak_penerima =>
                    $pihak->nama_pihak . ' - ' .
                    ($pihak->jenisPihak?->nama_jenis_pihak ?? 'Tanpa jenis'),
            ])
            ->all();
    }

    private static function parseNominal($value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $value = trim((string) $value);

        // Nilai database: 37550000.00. Input Rupiah: 37.550.000.
        // Titik dengan 1-2 digit di belakangnya diperlakukan sebagai desimal.
        if (preg_match('/^-?\d+\.\d{1,2}$/', $value)) {
            return (float) $value;
        }

        // Format Rupiah: hapus pemisah ribuan dan karakter selain angka.
        $angka = preg_replace('/\D/', '', $value);

        return $angka === '' ? 0 : (float) $angka;
    }

    private static function hitungTotalAlokasi($kelompok): float
    {
        $total = 0;

        foreach (($kelompok ?? []) as $pemesanan) {
            foreach (['layanan', 'layananTambahan'] as $jenis) {
                foreach (($pemesanan[$jenis] ?? []) as $layanan) {
                    foreach (($layanan['penerima'] ?? []) as $penerima) {
                        $total += self::parseNominal(
                            $penerima['nominal_bagian'] ?? 0
                        );
                    }
                }
            }
        }

        return $total;
    }

    private static function getPembayaranOptions($bulan, $tahun): array
    {
        if (! $bulan || ! $tahun) {
            return [];
        }

        // Samakan sumber nomor urut dengan PembayaransTable:
        // satu baris per id_pemesanan, prioritaskan pembayaran Menunggu Verifikasi,
        // jika tidak ada gunakan pembayaran dengan id_pembayaran terbesar.
        $urutanTabel = Pembayaran::query()
            ->selectRaw("\n                id_pemesanan,\n                COALESCE(\n                    MAX(CASE WHEN status_pembayaran = 'Menunggu Verifikasi' THEN id_pembayaran END),\n                    MAX(id_pembayaran)\n                ) AS id_pembayaran_tabel\n            ")
            ->groupBy('id_pemesanan')
            ->orderBy('id_pemesanan')
            ->get();

        // Buat peta posisi seperti rowIndex() pada tabel Pembayaran.
        $nomorUrutPerPemesanan = [];

        foreach ($urutanTabel as $index => $baris) {
            $nomorUrutPerPemesanan[$baris->id_pemesanan] = $index + 1;
        }

        // Ambil satu ID pembayaran terverifikasi paling awal sebagai ID acuan
        // untuk setiap pemesanan yang belum pernah dibagikan pendapatannya.
        $pembayarans = Pembayaran::query()
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereIn('id_pembayaran', function ($query) {
                $query->selectRaw('MIN(id_pembayaran)')
                    ->from('pembayarans')
                    ->where('status_pembayaran', 'Terverifikasi')
                    ->groupBy('id_pemesanan');
            })
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->whereNotIn('id_pemesanan', function ($query) {
                $query->select('p.id_pemesanan')
                    ->from('pembagian_pendapatan as pp')
                    ->join('pembayarans as p', 'p.id_pembayaran', '=', 'pp.id_pembayaran')
                    ->whereNotNull('pp.id_pembayaran');
            })
            // PembayaransTable juga menganggap pemesanan sudah dipakai
            // jika id_pemesanan sudah tercatat di tabel detail pembagian.
            ->whereNotIn('id_pemesanan', function ($query) {
                $query->select('id_pemesanan')
                    ->from('detail_pembagian_pendapatan')
                    ->whereNotNull('id_pemesanan');
            })
            ->get(['id_pembayaran', 'id_pemesanan']);

        $options = [];

        foreach ($pembayarans as $pembayaran) {
            $nomorUrut = $nomorUrutPerPemesanan[$pembayaran->id_pemesanan] ?? null;

            if ($nomorUrut === null) {
                continue;
            }

            // Key adalah ID pembayaran asli untuk foreign key.
            // Label adalah nomor rowIndex() dari tabel Pembayaran.
            $options[$pembayaran->id_pembayaran] = (string) $nomorUrut;
        }

        // Urutkan dropdown mengikuti nomor yang sama dengan tabel Pembayaran.
        uasort($options, fn ($a, $b) => (int) $a <=> (int) $b);

        return $options;
    }

    private static function loadPembayaran(
        Set $set,
        ?int $idPembayaran,
        $bulan,
        $tahun
    ): void {
        $set('kelompokPemesanan', []);
        $set('total_pendapatan', 0);
        $set('periode', null);

        if (! $bulan || ! $tahun || ! $idPembayaran) {
            return;
        }

        $pembayaran = Pembayaran::query()
            ->with([
                'pemesanan.wisatawan',
                'pemesanan.jadwalKunjungan',
                'pemesanan.pembayarans',
                'pemesanan.paketWisata.detailPaketWisata.layanan',
                'pemesanan.layananTambahan.layanan',
            ])
            ->find($idPembayaran);

        if (! $pembayaran || $pembayaran->status_pembayaran !== 'Terverifikasi') {
            self::notifikasiPembayaranTidakValid($set);
            return;
        }

        // Pastikan ID yang dipilih adalah ID pembayaran terverifikasi
        // paling awal untuk pemesanan tersebut (ID acuan tetap).
        $idPembayaranPertama = Pembayaran::query()
            ->where('id_pemesanan', $pembayaran->id_pemesanan)
            ->where('status_pembayaran', 'Terverifikasi')
            ->min('id_pembayaran');

        if ((int) $idPembayaranPertama !== (int) $idPembayaran) {
            self::notifikasiPembayaranTidakValid($set);
            return;
        }

        // Cek berdasarkan seluruh ID pembayaran milik pemesanan ini,
        // agar satu pemesanan tidak bisa dibagikan dua kali.
        $sudahDibagikan = PembagianPendapatan::query()
            ->whereIn('id_pembayaran', function ($query) use ($pembayaran) {
                $query->select('id_pembayaran')
                    ->from('pembayarans')
                    ->where('id_pemesanan', $pembayaran->id_pemesanan);
            })
            ->exists();

        if ($sudahDibagikan) {
            self::notifikasiPembayaranTidakValid($set);
            return;
        }

        $pemesanan = $pembayaran->pemesanan;

        if (! $pemesanan || ! $pemesanan->paketWisata) {
            Notification::make()
                ->warning()
                ->title('Data pemesanan tidak lengkap')
                ->body('Data pemesanan atau paket wisata tidak ditemukan.')
                ->send();

            $set('id_pembayaran', null);
            return;
        }

        $tanggalKunjungan = $pemesanan->jadwalKunjungan?->tanggal;

        if (! $tanggalKunjungan) {
            Notification::make()
                ->warning()
                ->title('Tanggal kunjungan tidak ditemukan')
                ->body('Jadwal kunjungan pada pemesanan ini belum tersedia.')
                ->send();

            $set('id_pembayaran', null);
            return;
        }

        $tanggalKunjungan = \Carbon\Carbon::parse($tanggalKunjungan);

        if (
            (int) $tanggalKunjungan->format('m') !== (int) $bulan ||
            (int) $tanggalKunjungan->format('Y') !== (int) $tahun
        ) {
            Notification::make()
                ->warning()
                ->title('Tanggal kunjungan tidak sesuai')
                ->body('Tanggal kunjungan tidak sesuai dengan bulan dan tahun yang dipilih.')
                ->send();

            $set('id_pembayaran', null);
            return;
        }

        $paket = $pemesanan->paketWisata;
        $details = $paket->detailPaketWisata;

        if ($details->isEmpty()) {
            Notification::make()
                ->warning()
                ->title('Layanan tidak ditemukan')
                ->body('Paket wisata ini belum memiliki layanan.')
                ->send();

            $set('id_pembayaran', null);
            return;
        }

        $layananRows = [];

        foreach ($details as $detail) {
            $layanan = $detail->layanan;

            if (! $layanan) {
                continue;
            }

            $layananRows[] = [
                'id_layanan' => $layanan->id_layanan,
                'nama_layanan' => $layanan->nama_layanan,
                'penerima' => [],
            ];
        }

        $layananTambahanRows = [];

        foreach ($pemesanan->layananTambahan as $tambahan) {
            $layanan = $tambahan->layanan;

            if (! $layanan) {
                continue;
            }

            $layananTambahanRows[] = [
                'id_layanan_tambahan' => $tambahan->id_layanan_tambahan,
                'id_layanan' => $layanan->id_layanan,
                'nama_layanan' => $layanan->nama_layanan,
                'jumlah' => $tambahan->jumlah,
                'penerima' => [],
            ];
        }

        // Jumlahkan seluruh pembayaran yang sudah terverifikasi
        // untuk pemesanan yang sama, bukan hanya nominal dari satu ID pembayaran.
        $totalDibayar = (float) Pembayaran::query()
            ->where('id_pemesanan', $pemesanan->id_pemesanan)
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');

        $kelompok = [[
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'nomor_pemesanan' => $pemesanan->id_pemesanan,
            'nama_wisatawan' => $pemesanan->wisatawan?->nama ?? '-',
            'nama_rombongan' => $pemesanan->nama_rombongan ?? '-',
            'tanggal_kunjungan' => $tanggalKunjungan->format('d-m-Y'),
            'nama_paket' => $paket->nama_paket ?? '-',
            'total' => number_format($totalDibayar, 0, ',', '.'),
            'layanan' => $layananRows,
            'layananTambahan' => $layananTambahanRows,
        ]];

        $periode = $tahun . '-' . str_pad(
            (string) $bulan,
            2,
            '0',
            STR_PAD_LEFT
        );

        $set('periode', $periode);

        $set('total_pendapatan', number_format(
            $totalDibayar,
            0,
            ',',
            '.'
        ));

        $set('kelompokPemesanan', $kelompok);
    }

    private static function notifikasiPembayaranTidakValid(Set $set): void
    {
        Notification::make()
            ->warning()
            ->title('Pembayaran tidak ditemukan')
            ->body('Pembayaran tidak valid, belum terverifikasi, atau sudah pernah dibagikan.')
            ->send();

        $set('id_pembayaran', null);
    }
}
