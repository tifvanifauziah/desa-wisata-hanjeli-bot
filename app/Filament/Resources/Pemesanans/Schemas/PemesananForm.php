<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\JadwalKunjungan;

class PemesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_wisatawan')
                    ->label('Nama Pemesanan')
                    ->relationship('wisatawan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('id_jadwal')
                    ->label('Jadwal Kunjungan')
                    ->options(fn () => JadwalKunjungan::query()
                        ->orderBy('tanggal')
                        ->get()
                        ->mapWithKeys(fn ($jadwal) => [
                            $jadwal->id_jadwal => $jadwal->tanggal
                                ->translatedFormat('d F Y'),
                        ])
                        ->toArray()
                    )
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
                        'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                        'Selesai' => 'Selesai',
                        'Dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('Menunggu Pembayaran')
                    ->required(),
            ]);
    }
}
