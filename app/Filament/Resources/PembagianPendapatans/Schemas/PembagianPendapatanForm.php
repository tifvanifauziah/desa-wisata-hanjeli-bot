<?php

namespace App\Filament\Resources\PembagianPendapatans\Schemas;

use App\Models\DetailPembagianPendapatan;
use App\Models\Pembayaran;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class PembagianPendapatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Hidden::make('id_user')
                ->default(fn () => Auth::id()),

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

            Hidden::make('periode'),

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
                ->formatStateUsing(fn ($state) => $state !== null
                    ? number_format(
                        (float) preg_replace('/[^\d]/', '', (string) $state),
                        0,
                        ',',
                        '.'
                    )
                    : '0'
                )
                ->dehydrated(false)
                ->required(),

            // ==========================================
            // RINGKASAN ALOKASI OTOMATIS
            // ==========================================

            Section::make('Ringkasan Alokasi Pendapatan')
                ->description(
                    'Nilai alokasi dan sisa pendapatan diperbarui otomatis saat nominal layanan diisi.'
                )
                ->columns(2)
                ->schema([

                    Placeholder::make('total_alokasi')
                        ->label('Total Alokasi')
                        ->content(function (Get $get): string {
                            $total = self::hitungTotalAlokasi(
                                $get('kelompokPemesanan')
                            );

                            return 'Rp ' . number_format(
                                $total,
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

                            $sisa = $pendapatan - $alokasi;

                            return 'Rp ' . number_format(
                                $sisa,
                                0,
                                ',',
                                '.'
                            );
                        }),

                ])
                ->columnSpanFull(),

            DatePicker::make('tanggal_perhitungan')
                ->label('Tanggal Perhitungan')
                ->default(now())
                ->required(),

            // ==========================================
            // INFORMASI PEMESANAN
            // ==========================================

            Repeater::make('kelompokPemesanan')
                ->label('Informasi Pemesanan')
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

                    // ======================================
                    // RINCIAN LAYANAN
                    // ======================================

                    Repeater::make('layanan')
                        ->label('Rincian Layanan')
                        ->schema([

                            Hidden::make('id_layanan')
                                ->required(),

                            Hidden::make('id_pihak_penerima')
                                ->required(),

                            TextInput::make('nama_layanan')
                                ->label('Layanan')
                                ->readOnly()
                                ->dehydrated(false),

                            TextInput::make('nama_pihak_penerima')
                                ->label('Pihak Penerima')
                                ->readOnly()
                                ->dehydrated(false),

                            TextInput::make('nominal_bagian')
                                ->label('Nominal Pembagian')
                                ->prefix('Rp')
                                ->numeric()
                                ->step(1)
                                ->minValue(1)
                                ->live(debounce: 500)
                                ->required(),

                        ])
                        ->columns(3)
                        ->defaultItems(0)
                        ->addable(false)
                        ->deletable(false)
                        ->reorderable(false)
                        ->columnSpanFull(),

                ])
                ->defaultItems(0)
                ->addable(false)
                ->deletable(false)
                ->reorderable(false)
                ->columnSpanFull(),

            // ==========================================
            // REKAPITULASI PER PIHAK PENERIMA
            // ==========================================

            Section::make('Rekapitulasi Pihak Penerima')
                ->description(
                    'Total nominal yang diterima oleh setiap pihak, digabung berdasarkan pihak penerima yang sama.'
                )
                ->schema([
                    Placeholder::make('rekapitulasi_pihak_penerima')
                        ->label('')
                        ->content(fn (Get $get): HtmlString => self::renderRekapitulasiPihakPenerima(
                            $get('kelompokPemesanan')
                        )),
                ])
                ->columnSpanFull(),

        ]);
    }

    /**
     * Mengubah nilai nominal menjadi angka.
     */
    private static function parseNominal($value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        return (float) preg_replace('/[^\d]/', '', (string) $value);
    }

    /**
     * Menghitung seluruh nominal alokasi layanan.
     */
    private static function hitungTotalAlokasi($kelompok): float
    {
        $total = 0;

        foreach (($kelompok ?? []) as $pemesanan) {
            foreach (($pemesanan['layanan'] ?? []) as $layanan) {
                $total += self::parseNominal(
                    $layanan['nominal_bagian'] ?? 0
                );
            }
        }

        return $total;
    }

    /**
     * Membuat tabel rekapitulasi nominal berdasarkan pihak penerima.
     */
    private static function renderRekapitulasiPihakPenerima($kelompok): HtmlString
    {
        $rekap = [];

        foreach (($kelompok ?? []) as $pemesanan) {
            foreach (($pemesanan['layanan'] ?? []) as $layanan) {
                $idPihak = $layanan['id_pihak_penerima'] ?? null;

                if ($idPihak === null || $idPihak === '') {
                    continue;
                }

                $key = (string) $idPihak;

                if (! isset($rekap[$key])) {
                    $rekap[$key] = [
                        'nama_pihak_penerima' => $layanan['nama_pihak_penerima'] ?? 'Pihak penerima',
                        'total' => 0,
                    ];
                }

                $rekap[$key]['total'] += self::parseNominal(
                    $layanan['nominal_bagian'] ?? 0
                );
            }
        }

        if (empty($rekap)) {
            return new HtmlString(
                '<p style="color: #6b7280; margin: 0;">Pilih pembayaran untuk menampilkan rekapitulasi pihak penerima.</p>'
            );
        }

        $totalKeseluruhan = 0;

        $html = '
            <div style="width: 100%; overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="background-color: #f3f4f6; border-bottom: 1px solid #d1d5db;">
                            <th style="padding: 12px; text-align: left; font-weight: 600;">Pihak Penerima</th>
                            <th style="padding: 12px; text-align: right; font-weight: 600;">Total Diterima</th>
                        </tr>
                    </thead>
                    <tbody>
        ';

        foreach ($rekap as $pihak) {
            $totalKeseluruhan += $pihak['total'];

            $namaPihak = e($pihak['nama_pihak_penerima']);
            $nominal = 'Rp ' . number_format($pihak['total'], 0, ',', '.');

            $html .= '
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">' . $namaPihak . '</td>
                    <td style="padding: 12px; text-align: right; white-space: nowrap;">' . $nominal . '</td>
                </tr>
            ';
        }

        $html .= '
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f9fafb; border-top: 2px solid #d1d5db; font-weight: 700;">
                            <td style="padding: 12px;">Total Pembagian</td>
                            <td style="padding: 12px; text-align: right; white-space: nowrap;">Rp ' . number_format($totalKeseluruhan, 0, ',', '.') . '</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        ';

        return new HtmlString($html);
    }

    /**
     * Mengambil pembayaran berdasarkan nomor urut
     * yang sama dengan tabel Pembayaran.
     */
    private static function getPembayaranOptions($bulan, $tahun): array
    {
        if (! $bulan || ! $tahun) {
            return [];
        }

        $semuaPembayaran = Pembayaran::query()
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
            ->with('pemesanan.jadwalKunjungan')
            ->orderBy('id_pemesanan')
            ->get();

        $sudahDibagikan = DetailPembagianPendapatan::query()
            ->whereNotNull('id_pemesanan')
            ->pluck('id_pemesanan')
            ->all();

        $options = [];

        foreach ($semuaPembayaran as $index => $pembayaran) {
            $tanggal = $pembayaran->pemesanan?->jadwalKunjungan?->tanggal;

            if (! $tanggal) {
                continue;
            }

            if (
                $tanggal->format('m') !== str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) ||
                $tanggal->format('Y') !== (string) $tahun
            ) {
                continue;
            }

            if ($pembayaran->status_pembayaran !== 'Terverifikasi') {
                continue;
            }

            if (in_array($pembayaran->id_pemesanan, $sudahDibagikan)) {
                continue;
            }

            $options[$pembayaran->id_pembayaran] = (string) ($index + 1);
        }

        return $options;
    }

    /**
     * Memuat data pemesanan dan layanan
     * berdasarkan satu ID pembayaran.
     */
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
            ->where('status_pembayaran', 'Terverifikasi')
            ->whereNotIn('id_pemesanan', $sudahDibagikan)
            ->whereHas('pemesanan.jadwalKunjungan', function ($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $bulan);
            })
            ->with([
                'pemesanan.wisatawan',
                'pemesanan.jadwalKunjungan',
                'pemesanan.paketWisata.detailPaketWisata.layanan.pihakPenerima',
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

            if (! $layanan || ! $layanan->pihakPenerima) {
                Notification::make()
                    ->warning()
                    ->title('Data layanan belum lengkap')
                    ->body('Pastikan setiap layanan sudah memiliki pihak penerima.')
                    ->persistent()
                    ->send();

                $set('id_pembayaran', null);

                return;
            }

            $pihak = $layanan->pihakPenerima;

            $layananRows[] = [
                'id_layanan' => $layanan->id_layanan,
                'id_pihak_penerima' => $pihak->id_pihak_penerima,
                'nama_layanan' => $layanan->nama_layanan,
                'nama_pihak_penerima' => $pihak->nama_pihak,
                'nominal_bagian' => null,
            ];
        }

        $kelompok = [[
            'id_pemesanan' => $pemesanan->id_pemesanan,
            'nomor_pemesanan' => $pemesanan->id_pemesanan,
            'nama_wisatawan' => $pemesanan->wisatawan?->nama ?? '-',
            'nama_rombongan' => $pemesanan->nama_rombongan ?? '-',
            'tanggal_kunjungan' => $pemesanan->jadwalKunjungan?->tanggal?->format('d-m-Y') ?? '-',
            'nama_paket' => $paket->nama_paket ?? '-',

            'total' => number_format(
                (float) $pembayaran->nominal,
                0,
                ',',
                '.'
            ),

            'layanan' => $layananRows,
        ]];

        $set('periode', $periode);

        $set('total_pendapatan', number_format(
            (float) $pembayaran->nominal,
            0,
            ',',
            '.'
        ));

        $set('kelompokPemesanan', $kelompok);
    }
}
