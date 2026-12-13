<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Grid::make(2)
                    ->schema([

                        TextInput::make('id_pemesanan')
                            ->label('ID Pemesanan')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->dehydrated(),

                        TextInput::make('id_user')
                            ->label('ID Admin')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Diisi otomatis saat verifikasi'),

                        DateTimePicker::make('tanggal_bayar')
                            ->label('Tanggal dan Jam Pembayaran')
                            ->displayFormat('d M Y H:i')
                            ->seconds(false),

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

                        Select::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->options([
                                'Transfer Bank' => 'Transfer Bank',
                                'Tunai' => 'Tunai',
                                'QRIS' => 'QRIS',
                            ])
                            ->placeholder('Pilih Metode Pembayaran')
                            ->required(),

                        TextInput::make('nominal')
                            ->label('Nominal Pembayaran')
                            ->prefix('Rp')
                            ->required()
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
                            ->helperText(
                                'Masukkan nominal pembayaran. Contoh: Rp4.675.000.'
                            ),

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

                    ]),

            ]);
    }
}
