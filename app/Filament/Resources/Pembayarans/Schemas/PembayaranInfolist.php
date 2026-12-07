<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class PembayaranInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $whiteBox = [
            'style' => '
                display: block;
                background-color: #ffffff !important;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 12px;
                margin-bottom: 4px;
                box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            ',
        ];

        return $schema
            ->components([
                Grid::make(2)
                    ->schema([

                        TextEntry::make('id_pembayaran')
                            ->label('ID Pembayaran')
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('id_pemesanan')
                            ->label('ID Pemesanan')
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('id_user')
                            ->label('ID Admin')
                            ->placeholder('-')
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('tanggal_bayar')
                            ->label('Tanggal Pembayaran')
                            ->dateTime('d M Y H:i')
                            ->timezone('Asia/Jakarta')
                            ->placeholder('-')
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('status_pembayaran')
                            ->label('Status Pembayaran')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Menunggu Pembayaran' => 'gray',
                                'Menunggu Verifikasi' => 'warning',
                                'Terverifikasi' => 'success',
                                'Ditolak' => 'danger',
                                default => 'gray',
                            })
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->extraEntryWrapperAttributes($whiteBox),

                        TextEntry::make('nominal')
                            ->label('Nominal Pembayaran')
                            ->money('IDR', locale: 'id')
                            ->extraEntryWrapperAttributes($whiteBox),

                        ImageEntry::make('bukti_pembayaran')
                            ->label('Bukti Pembayaran')
                            ->getStateUsing(
                                fn ($record) => $record->bukti_pembayaran
                                    ? asset('storage/' . $record->bukti_pembayaran)
                                    : null
                            )
                            ->imageHeight(190)
                            ->extraEntryWrapperAttributes($whiteBox)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),
            ]);
    }
}
