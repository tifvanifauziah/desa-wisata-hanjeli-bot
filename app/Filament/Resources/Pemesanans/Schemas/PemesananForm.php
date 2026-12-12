<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use App\Models\JadwalKunjungan;
use App\Models\Layanan;
use App\Models\PaketWisata;
use App\Models\Wisatawan;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PemesananForm
{
    /**
     * Mengambil satuan harga dari layanan.
     */
    private static function getSatuan(int|string|null $idLayanan): string
    {
        if (! $idLayanan) {
            return '';
        }

        $layanan = Layanan::with('satuanHarga')->find($idLayanan);

        return strtolower(
            trim($layanan?->satuanHarga?->nama_satuan ?? '')
        );
    }

    /**
     * Menghitung jumlah layanan berdasarkan satuan.
     *
     * Per Rombongan = 1.
     * Satuan lainnya = jumlah yang diinput admin.
     */
    private static function getJumlahLayanan(
        array $item,
    ): int {
        $satuan = self::getSatuan($item['id_layanan'] ?? null);

        if (str_contains($satuan, 'rombongan')) {
            return 1;
        }

        return max(1, (int) ($item['jumlah'] ?? 1));
    }

    /**
     * Menghitung total seluruh layanan tambahan.
     */
    private static function hitungTotalLayanan(array $daftarLayanan): float
    {
        $total = 0;

        foreach ($daftarLayanan as $item) {
            $layanan = Layanan::find($item['id_layanan'] ?? null);

            if (! $layanan) {
                continue;
            }

            $jumlah = self::getJumlahLayanan($item);

            $total += (float) $layanan->harga * $jumlah;
        }

        return $total;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            /*
            |--------------------------------------------------------------------------
            | 1. DATA WISATAWAN
            |--------------------------------------------------------------------------
            */

            Section::make('Data Wisatawan')
                ->schema([

                    Toggle::make('wisatawan_baru')
                        ->label('Tambah Wisatawan Baru')
                        ->default(false)
                        ->live()
                        ->columnSpanFull(),

                    Select::make('id_wisatawan')
                        ->label('Pilih Wisatawan')
                        ->options(fn () => Wisatawan::query()
                            ->orderBy('nama')
                            ->pluck('nama', 'id_wisatawan')
                            ->toArray())
                        ->searchable()
                        ->preload()
                        ->required(fn (Get $get) => ! $get('wisatawan_baru'))
                        ->visible(fn (Get $get) => ! $get('wisatawan_baru'))
                        ->columnSpanFull(),

                    TextInput::make('nama_wisatawan_baru')
                        ->label('Nama Wisatawan')
                        ->required(fn (Get $get) => (bool) $get('wisatawan_baru'))
                        ->visible(fn (Get $get) => (bool) $get('wisatawan_baru')),

                    TextInput::make('no_telp_wisatawan_baru')
                        ->label('Nomor Telepon')
                        ->tel()
                        ->required(fn (Get $get) => (bool) $get('wisatawan_baru'))
                        ->visible(fn (Get $get) => (bool) $get('wisatawan_baru')),

                    TextInput::make('nama_rombongan')
                        ->label('Nama Rombongan')
                        ->maxLength(255)
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

            /*
            |--------------------------------------------------------------------------
            | 2. INFORMASI PEMESANAN
            |--------------------------------------------------------------------------
            */

            Section::make('Informasi Pemesanan')
                ->schema([

                    Select::make('id_paket')
                        ->label('Paket Wisata')
                        ->options(fn () => PaketWisata::query()
                            ->orderBy('nama_paket')
                            ->pluck('nama_paket', 'id_paket')
                            ->toArray())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(),

                    Placeholder::make('harga_paket_preview')
                        ->label('Harga Paket Per Orang')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            return $paket
                                ? 'Rp ' . number_format(
                                    (float) $paket->harga,
                                    0,
                                    ',',
                                    '.'
                                )
                                : '-';
                        }),

                    Placeholder::make('durasi_paket_preview')
                        ->label('Durasi Paket')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            return $paket
                                ? $paket->durasi . ' Hari'
                                : '-';
                        }),

                    Select::make('tanggal_mulai')
                        ->label('Tanggal Mulai Kunjungan')
                        ->options(fn () => JadwalKunjungan::query()
                            ->where('status_jadwal', '!=', 'Ditutup')
                            ->orderBy('tanggal')
                            ->get()
                            ->mapWithKeys(fn ($jadwal) => [
                                $jadwal->tanggal->toDateString() =>
                                    $jadwal->tanggal->translatedFormat('d F Y'),
                            ])
                            ->toArray())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(),

                    TextInput::make('tanggal_pesan')
                        ->label('Tanggal Pemesanan')
                        ->default(now()->toDateString())
                        ->readOnly()
                        ->required(),

                    TextInput::make('jumlah_wisatawan')
                        ->label('Jumlah Wisatawan')
                        ->numeric()
                        ->minValue(1)
                        ->default(1)
                        ->required()
                        ->live(),

                    Placeholder::make('total_paket_preview')
                        ->label('Total Harga Paket')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            $jumlah = (int) ($get('jumlah_wisatawan') ?? 0);

                            if (! $paket || $jumlah < 1) {
                                return 'Rp 0';
                            }

                            $total = (float) $paket->harga * $jumlah;

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        }),

                    Select::make('status_pemesanan')
                        ->label('Status Pemesanan')
                        ->options([
                            'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                            'Selesai' => 'Selesai',
                            'Dibatalkan' => 'Dibatalkan',
                        ])
                        ->default('Menunggu Pembayaran')
                        ->required(),

                ])
                ->columns(2)
                ->columnSpanFull(),

            /*
            |--------------------------------------------------------------------------
            | 3. LAYANAN TAMBAHAN
            |--------------------------------------------------------------------------
            */

            Section::make('Layanan Tambahan')
                ->description('Tambahkan layanan yang dipilih wisatawan.')
                ->schema([

                    Repeater::make('layanan')
                        ->label('Daftar Layanan')
                        ->defaultItems(0)
                        ->addActionLabel('Tambah Layanan')
                        ->reorderable(false)
                        ->schema([

                            Select::make('id_layanan')
                                ->label('Pilih Layanan')
                                ->options(fn () => Layanan::query()
                                    ->with('satuanHarga')
                                    ->orderBy('nama_layanan')
                                    ->get()
                                    ->mapWithKeys(fn ($layanan) => [
                                        $layanan->id_layanan =>
                                            $layanan->nama_layanan .
                                            ' - Rp ' .
                                            number_format(
                                                (float) $layanan->harga,
                                                0,
                                                ',',
                                                '.'
                                            ) .
                                            ' (' .
                                            ($layanan->satuanHarga?->nama_satuan
                                                ?? 'Satuan belum diatur') .
                                            ')',
                                    ])
                                    ->toArray())
                                ->searchable()
                                ->required()
                                ->live(),

                            TextInput::make('jumlah')
                                ->label('Jumlah')
                                ->numeric()
                                ->minValue(1)
                                ->default(1)

                                // Hanya Per Rombongan yang tidak membutuhkan input jumlah.
                                ->visible(fn (Get $get) => ! str_contains(
                                    self::getSatuan($get('id_layanan')),
                                    'rombongan'
                                ))

                                ->required(fn (Get $get) => ! str_contains(
                                    self::getSatuan($get('id_layanan')),
                                    'rombongan'
                                ))

                                ->live()
                                ->helperText(
                                    'Isi jumlah orang, jam, unit, atau satuan lainnya.'
                                ),

                        ])
                        ->columns(2)
                        ->columnSpanFull(),

                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL LAYANAN TAMBAHAN
                    |--------------------------------------------------------------------------
                    */

                    Placeholder::make('total_layanan_preview')
                        ->label('Perkiraan Total Layanan Tambahan')
                        ->content(function (Get $get) {

                            $total = self::hitungTotalLayanan(
                                $get('layanan') ?? []
                            );

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        })
                        ->columnSpanFull(),

                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL PEMBAYARAN
                    |--------------------------------------------------------------------------
                    */

                    Placeholder::make('total_pembayaran_preview')
                        ->label('Perkiraan Total Pembayaran')
                        ->content(function (Get $get) {

                            $paket = PaketWisata::find($get('id_paket'));

                            $jumlahWisatawan = (int) (
                                $get('jumlah_wisatawan') ?? 0
                            );

                            $totalPaket = $paket
                                ? (float) $paket->harga * $jumlahWisatawan
                                : 0;

                            $totalLayanan = self::hitungTotalLayanan(
                                $get('layanan') ?? []
                            );

                            $total = $totalPaket + $totalLayanan;

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        })
                        ->columnSpanFull(),

                ])
                ->columns(1)
                ->columnSpanFull(),

        ]);
    }
}
