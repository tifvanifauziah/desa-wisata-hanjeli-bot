<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PembayaranInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id_pembayaran')
                    ->label('ID Pembayaran'),

                TextEntry::make('id_pemesanan')
                    ->label('ID Pemesanan'),

                TextEntry::make('id_user')
                    ->label('ID User'),

                TextEntry::make('tanggal_bayar')
                    ->label('Tanggal Pembayaran')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-'),

                TextEntry::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->badge(),

                TextEntry::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->placeholder('Belum ada bukti pembayaran'),

                TextEntry::make('metode_pembayaran')
                    ->label('Metode Pembayaran'),

                TextEntry::make('nominal')
                    ->label('Nominal Pembayaran')
                    ->money('IDR', locale: 'id'),
            ]);
    }
}
