<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PemesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_wisatawan')
                    ->label('Wisatawan')
                    ->relationship('wisatawan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('id_jadwal')
                    ->label('Jadwal Kunjungan')
                    ->relationship('jadwalKunjungan', 'tanggal')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('id_paket')
                    ->label('Paket Wisata')
                    ->relationship('paketWisata', 'nama_paket')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal_pesan')
                    ->label('Tanggal Pemesanan')
                    ->required(),

                TextInput::make('jumlah_wisatawan')
                    ->label('Jumlah Wisatawan')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('total_biaya')
                    ->label('Total Biaya')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Select::make('status_pemesanan')
                    ->label('Status Pemesanan')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'dikonfirmasi' => 'Dikonfirmasi',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('menunggu')
                    ->required(),
            ]);
    }
}
