<?php

namespace App\Filament\Resources\PembagianPendapatans\Schemas;

use App\Models\DetailPembagianPendapatan;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Filament\Support\RawJs;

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
                                ->searchable()
                                ->native(false)
                                ->live()
                                ->required()
                                ->options(fn (Get $get) => self::getPembayaranOptions(
                                    $get('bulan'),
                                    $get('tahun')
                                ))
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    self::loadPembayaran(
                                        $set,
                                        $state ? [(int) $state] : [],
                                        $get('bulan'),
                                        $get('tahun')
                                    );
                                }),

                            TextInput::make('total_pendapatan')
                                ->label('Total Pendapatan')
                                ->prefix('Rp')
                                ->readOnly()
                                ->formatStateUsing(fn ($state) =>
                                    number_format(
                                        self::parseNominal($state),
                                        0,
                                        ',',
                                        '.'
                                    )
                                )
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
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

            Section::make('Ringkasan Alokasi Pendapatan')
                ->description(
                    'Total alokasi dan sisa pendapatan diperbarui otomatis saat nominal penerima diisi.'
                )
                ->columns(2)
                ->schema([

                    Placeholder::make('total_alokasi')
                        ->label('Total Alokasi')
                        ->content(function (Get $get): string {
                            return 'Rp ' . number_format(
                                self::hitungTotalAlokasi($get('kelompokPemesanan')),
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
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

            Section::make('Informasi Pemesanan')
                ->schema([

                    Repeater::make('kelompokPemesanan')
                        ->label('Daftar Pemesanan')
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
                                    'Pilih satu atau beberapa pihak penerima untuk setiap layanan paket.'
                                )
                                ->schema([

                                    Repeater::make('layanan')
                                        ->label('Rincian Layanan Paket')
                                        ->schema([

                                            Hidden::make('id_layanan')
                                                ->required(),

                                            TextInput::make('nama_layanan')
                                                ->label('Nama Layanan')
                                                ->readOnly()
                                                ->dehydrated(false)
                                                ->columnSpanFull(),

                                            Repeater::make('penerima')
                                                ->label('Daftar Penerima')
                                                ->schema([

                                                    Select::make('id_pihak_penerima')
                                                        ->label('Pihak Penerima')
                                                        ->options(fn () => self::getPihakPenerimaOptions())
                                                        ->searchable()
                                                        ->native(false)
                                                        ->required()
                                                        ->live()
                                                        ->columnSpan(2),

                                                    TextInput::make('nominal_bagian')
                                                        ->label('Nominal Pembagian')
                                                        ->prefix('Rp')
                                                        ->mask(RawJs::make(<<<'JS'
                                                            $money($input, ',', '.', 0)
                                                        JS))
                                                        ->dehydrateStateUsing(fn ($state) =>
                                                            preg_replace('/\D/', '', (string) $state)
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
                                    'Pilih satu atau beberapa pihak penerima untuk setiap layanan tambahan.'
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
                                                ->readOnly()
                                                ->dehydrated(false),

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
                                                        ->options(fn () => self::getPihakPenerimaOptions())
                                                        ->searchable()
                                                        ->native(false)
                                                        ->required()
                                                        ->live()
                                                        ->columnSpan(2),

                                                    TextInput::make('nominal_bagian')
                                                        ->label('Nominal Pembagian')
                                                        ->prefix('Rp')
                                                        ->mask(RawJs::make(<<<'JS'
                                                            $money($input, ',', '.', 0)
                                                        JS))
                                                        ->dehydrateStateUsing(fn ($state) =>
                                                            preg_replace('/\D/', '', (string) $state)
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
                ->columns(1)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

            Section::make('Rekapitulasi Pihak Penerima')
                ->description(
                    'Total nominal setiap pihak penerima dijumlahkan dari seluruh layanan paket dan layanan tambahan.'
                )
                ->schema([

                    Placeholder::make('rekap_pihak_penerima')
                        ->label('')
                        ->content(function (Get $get): HtmlString {

                            $kelompok = $get('kelompokPemesanan') ?? [];
                            $rekap = [];

                            foreach ($kelompok as $pemesanan) {

                                foreach ([
                                    'layanan',
                                    'layananTambahan',
                                ] as $jenis) {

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

                            $totalKeseluruhan = 0;

                            $html = '
                                <div style="width: 100%; overflow-x: auto;">
                                    <table style="
                                        width: 100%;
                                        border-collapse: collapse;
                                        font-size: 14px;
                                    ">
                                        <thead>
                                            <tr style="
                                                background-color: #f3f4f6;
                                                border-bottom: 1px solid #d1d5db;
                                            ">
                                                <th style="padding: 12px; text-align: left;">
                                                    No.
                                                </th>
                                                <th style="padding: 12px; text-align: left;">
                                                    Pihak Penerima
                                                </th>
                                                <th style="padding: 12px; text-align: right;">
                                                    Total Diterima
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            ';

                            $no = 1;

                            foreach ($rekap as $data) {

                                $totalKeseluruhan += $data['total'];

                                $html .= '
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td style="padding: 12px;">
                                            ' . $no++ . '
                                        </td>
                                        <td style="padding: 12px;">
                                            ' . e($data['nama_pihak']) . '
                                        </td>
                                        <td style="
                                            padding: 12px;
                                            text-align: right;
                                            white-space: nowrap;
                                        ">
                                            Rp ' . number_format(
                                                $data['total'],
                                                0,
                                                ',',
                                                '.'
                                            ) . '
                                        </td>
                                    </tr>
                                ';
                            }

                            $html .= '
                                        </tbody>
                                        <tfoot>
                                            <tr style="
                                                background-color: #f0fdf4;
                                                font-weight: bold;
                                                border-top: 2px solid #176B50;
                                            ">
                                                <td colspan="2" style="padding: 12px;">
                                                    Total Pembagian
                                                </td>
                                                <td style="
                                                    padding: 12px;
                                                    text-align: right;
                                                    white-space: nowrap;
                                                ">
                                                    Rp ' . number_format(
                                                        $totalKeseluruhan,
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) . '
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            ';

                            return new HtmlString($html);
                        }),

                ])
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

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

        $angka = preg_replace('/\D/', '', (string) $value);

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

        $sudahDibagikan = DetailPembagianPendapatan::query()
            ->whereNotNull('id_pemesanan')
            ->select('id_pemesanan');

        return Pembayaran::query()
            ->whereIn(
                'id_pembayaran',
                Pembayaran::query()
                    ->selectRaw('MAX(id_pembayaran)')
                    ->groupBy('id_pemesanan')
            )
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereNotIn('id_pemesanan', $sudahDibagikan)
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->orderBy('id_pembayaran')
            ->get()
            ->values()
            ->mapWithKeys(fn ($pembayaran, $index) => [
                $pembayaran->id_pembayaran => (string) ($index + 1),
            ])
            ->all();
    }

    private static function loadPembayaran(
        Set $set,
        array $ids,
        $bulan,
        $tahun
    ): void {
        $set('kelompokPemesanan', []);
        $set('total_pendapatan', 0);
        $set('periode', null);

        if (! $bulan || ! $tahun || empty($ids)) {
            return;
        }

        $idPembayaran = (int) $ids[0];
        $periode = $tahun . '-' . $bulan;

        $sudahDibagikan = DetailPembagianPendapatan::query()
            ->whereNotNull('id_pemesanan')
            ->select('id_pemesanan');

        $pembayaran = Pembayaran::query()
            ->where('id_pembayaran', $idPembayaran)
            ->whereIn(
                'id_pembayaran',
                Pembayaran::query()
                    ->selectRaw('MAX(id_pembayaran)')
                    ->groupBy('id_pemesanan')
            )
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereNotIn('id_pemesanan', $sudahDibagikan)
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->with([
                'pemesanan.wisatawan',
                'pemesanan.jadwalKunjungan',
                'pemesanan.pembayarans',
                'pemesanan.paketWisata.detailPaketWisata.layanan',
                'pemesanan.layananTambahan.layanan',
            ])
            ->first();

        if (! $pembayaran) {
            Notification::make()
                ->warning()
                ->title('Pembayaran tidak ditemukan')
                ->body('Pembayaran tidak valid, belum terverifikasi, atau sudah dibagikan.')
                ->send();

            $set('id_pembayaran', null);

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

        $totalDibayar = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'Terverifikasi')
            ->sum('nominal');

        $kelompok = [[

            'id_pemesanan' => $pemesanan->id_pemesanan,

            'nomor_pemesanan' => $pemesanan->id_pemesanan,

            'nama_wisatawan' => $pemesanan->wisatawan?->nama ?? '-',

            'nama_rombongan' => $pemesanan->nama_rombongan ?? '-',

            'tanggal_kunjungan' => $pemesanan->jadwalKunjungan?->tanggal?->format('d-m-Y') ?? '-',

            'nama_paket' => $paket->nama_paket ?? '-',

            'total' => number_format(
                $totalDibayar,
                0,
                ',',
                '.'
            ),

            'layanan' => $layananRows,

            'layananTambahan' => $layananTambahanRows,

        ]];

        $set('periode', $periode);

        $set('total_pendapatan', number_format(
            $totalDibayar,
            0,
            ',',
            '.'
        ));

        $set('kelompokPemesanan', $kelompok);
    }
}
