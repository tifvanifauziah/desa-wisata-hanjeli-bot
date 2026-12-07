<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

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
                            ->required(),

                        TextInput::make('id_user')
                            ->label('ID Admin')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Diisi otomatis saat verifikasi'),

                        DateTimePicker::make('tanggal_bayar')
                            ->label('Tanggal Pembayaran')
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
                            ->required(),

                        TextInput::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->required(),

                        TextInput::make('nominal')
                            ->label('Nominal Pembayaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->minValue(0),

                        Placeholder::make('preview_bukti')
                            ->label('Bukti Pembayaran')
                            ->content(function ($record) {
                                if (!$record || !$record->bukti_pembayaran) {
                                    return 'Belum ada bukti pembayaran.';
                                }

                                $url = asset(
                                    'storage/' . $record->bukti_pembayaran
                                );

                                return new HtmlString(
                                    '<a href="' . $url . '" target="_blank">' .
                                    '<img src="' . $url . '" ' .
                                    'style="max-width: 400px; height: auto; border-radius: 10px;">' .
                                    '</a>'
                                );
                            })
                            ->columnSpanFull(),

                    ]),
            ]);
    }
}
