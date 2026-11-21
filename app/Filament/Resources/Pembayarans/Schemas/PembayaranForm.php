<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_pemesanan')
                    ->label('ID Pemesanan')
                    ->numeric()
                    ->required(),

                TextInput::make('id_user')
                    ->label('ID User')
                    ->numeric()
                    ->required(),

                DateTimePicker::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran'),

                Select::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'berhasil' => 'Berhasil',
                        'ditolak' => 'Ditolak',
                    ])
                    ->required(),

                TextInput::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->helperText('Isi lokasi/path file bukti pembayaran jika sudah tersedia.'),

                TextInput::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->required(),

                TextInput::make('nominal')
                    ->label('Nominal Pembayaran')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),
            ]);
    }
}
