<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Pembayaran')
                ->description('Kelola informasi pembayaran dan bukti pembayaran wisatawan.')
                ->schema([

                    Grid::make(2)
                        ->schema([

                            // ID PEMESANAN
                            TextInput::make('id_pemesanan')
                                ->label('ID Pemesanan')
                                ->numeric()
                                ->required()
                                ->disabled()
                                ->dehydrated(),

                            // TANGGAL DAN JAM PEMBAYARAN
                            DateTimePicker::make('tanggal_bayar')
                                ->label('Tanggal dan Jam Pembayaran')
                                ->displayFormat('d M Y H:i')
                                ->seconds(false),

                            // STATUS PEMBAYARAN
                            Select::make('status_pembayaran')
                                ->label('Status Pembayaran')
                                ->options([
                                    'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                    'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                                    'Terverifikasi' => 'Terverifikasi',
                                    'Ditolak' => 'Ditolak',
                                ])
                                ->default('Menunggu Pembayaran')
                                ->disabled()
                                ->dehydrated(),

                            // TOTAL TAGIHAN (INFORMASI SAJA)
                            TextInput::make('total_tagihan_info')
                                ->label('Total Tagihan')
                                ->prefix('Rp')
                                ->disabled()
                                ->dehydrated(false)
                                ->formatStateUsing(function ($state, $record) {
                                    $pemesanan = $record?->pemesanan;

                                    if (! $pemesanan) {
                                        return '0';
                                    }

                                    $totalPaket = (float) (
                                        $pemesanan->paketWisata?->harga ?? 0
                                    ) * (int) ($pemesanan->jumlah_wisatawan ?? 0);

                                    $totalLayanan = (float) (
                                        $pemesanan->layananTambahan?->sum('subtotal') ?? 0
                                    );

                                    return number_format(
                                        $totalPaket + $totalLayanan,
                                        0,
                                        ',',
                                        '.'
                                    );
                                }),

                            // TOTAL DIBAYAR (INFORMASI SAJA)
                            TextInput::make('total_dibayar_info')
                                ->label('Total Dibayar')
                                ->prefix('Rp')
                                ->disabled()
                                ->dehydrated(false)
                                ->formatStateUsing(function ($state, $record) {
                                    $totalTerbayar = $record?->pemesanan?->pembayarans
                                        ?->where('status_pembayaran', 'Terverifikasi')
                                        ->sum('nominal') ?? 0;

                                    return number_format(
                                        (float) $totalTerbayar,
                                        0,
                                        ',',
                                        '.'
                                    );
                                }),

                            // SISA TAGIHAN (INFORMASI SAJA)
                            TextInput::make('sisa_tagihan_info')
                                ->label('Sisa Tagihan')
                                ->prefix('Rp')
                                ->disabled()
                                ->dehydrated(false)
                                ->formatStateUsing(function ($state, $record) {
                                    $pemesanan = $record?->pemesanan;

                                    if (! $pemesanan) {
                                        return '0';
                                    }

                                    $totalPaket = (float) (
                                        $pemesanan->paketWisata?->harga ?? 0
                                    ) * (int) ($pemesanan->jumlah_wisatawan ?? 0);

                                    $totalLayanan = (float) (
                                        $pemesanan->layananTambahan?->sum('subtotal') ?? 0
                                    );

                                    $totalTagihan = $totalPaket + $totalLayanan;

                                    $totalTerbayar = $pemesanan->pembayarans
                                        ?->where('status_pembayaran', 'Terverifikasi')
                                        ->sum('nominal') ?? 0;

                                    return number_format(
                                        max(0, $totalTagihan - (float) $totalTerbayar),
                                        0,
                                        ',',
                                        '.'
                                    );
                                }),

                            // METODE PEMBAYARAN
                            Select::make('metode_pembayaran')
                                ->label('Metode Pembayaran')
                                ->options([
                                    'Transfer Bank' => 'Transfer Bank',
                                    'Tunai' => 'Tunai',
                                    'QRIS' => 'QRIS',
                                ])
                                ->placeholder('Pilih Metode Pembayaran')
                                ->required(),

                            // NOMINAL PEMBAYARAN
                            // Tetap bisa diisi saat membuat pembayaran, tetapi dikunci saat edit.
                            TextInput::make('nominal')
                                ->label('Nominal Pembayaran')
                                ->prefix('Rp')
                                ->required()
                                ->disabled(fn ($record) => $record !== null)
                                ->dehydrated()
                                ->formatStateUsing(fn ($state) =>
                                    $state !== null
                                        ? number_format(
                                            (float) $state,
                                            0,
                                            ',',
                                            '.'
                                        )
                                        : null
                                )
                                ->dehydrateStateUsing(fn ($state) =>
                                    (int) preg_replace(
                                        '/\D/',
                                        '',
                                        (string) $state
                                    )
                                )
                                ->rules([
                                    'required',
                                    'regex:/^[0-9.]+$/',
                                ])
                                ->helperText(fn ($record) => $record
                                    ? 'Nominal transaksi ini tidak dapat diubah saat edit.'
                                    : 'Masukkan nominal pembayaran.'
                                ),

                            // UPLOAD BUKTI PEMBAYARAN
                            FileUpload::make('bukti_pembayaran')
                                ->label('Upload Bukti Pembayaran')
                                ->image()
                                ->disk('public')
                                ->directory('bukti-pembayaran')
                                ->visibility('public')
                                ->imagePreviewHeight('250')
                                ->maxSize(5120)
                                ->openable()
                                ->downloadable()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if ($state) {
                                        $set(
                                            'status_pembayaran',
                                            'Menunggu Verifikasi'
                                        );
                                    }
                                })
                                ->helperText(
                                    'Upload bukti pembayaran. Maksimal 5 MB.'
                                )
                                ->columnSpanFull(),

                        ])
                        ->columnSpanFull(),

                ])
                ->columns(1)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

        ]);
    }
}
