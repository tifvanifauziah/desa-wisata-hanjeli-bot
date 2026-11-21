<?php

namespace App\Filament\Resources\PaketWisatas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PaketWisataForm
{
    public static function configure(Schema $schema): Schema
    {
        $paketWisata = [
            'One Day Trip' => [
                'deskripsi' => 'Program eduwisata harian penuh aktivitas.',
                'harga' => 250000,
                'fasilitas' => implode("\n", [
                    'Storytelling Sejarah & Asal Usul Hanjeli',
                    'Edukasi & Praktik Menanam / Memanen',
                    'Demo Pengolahan (Menumbuk & Menggiling)',
                    'Workshop Olahan (Dodol / Brownies / Sabun Hanjeli)',
                    'Sesi Belanja Olahan Produk Hanjeli',
                    'Makan Siang Khas Desa (1x)',
                    'Penutupan & Dokumentasi Kegiatan',
                ]),
            ],

            '2D1N Hanjeli' => [
                'deskripsi' => 'Paket menginap singkat sarat edukasi.',
                'harga' => 550000,
                'fasilitas' => implode("\n", [
                    'Homestay / Penginapan Warga',
                    'Paket Atraksi Edukasi Pertanian',
                    'Paket Atraksi Olahan Hanjeli & Kerajinan',
                    'Makan Sesuai Itinerary',
                    'Tour Guide & Fasilitator Desa',
                    'Dokumentasi Kegiatan',
                ]),
            ],

            '3D2N Living With Hanjeli' => [
                'deskripsi' => 'Experience, Empowerment, and Sustainability',
                'harga' => 900000,
                'fasilitas' => implode("\n", [
                    'Homestay / Penginapan Asli Warga Desa',
                    'Shuttle Lokal Transportasi Desa',
                    'Tour Guide & Fasilitator Berpengalaman',
                    'Paket Lengkap Atraksi Desa Wisata Hanjeli',
                    'Tiket Masuk Wisata Geopark Ciletuh-Palabuhanratu',
                    'Konsumsi / Makan Sesuai Itinerary',
                ]),
            ],
        ];

        return $schema
            ->components([

                // DATA PAKET WISATA

                Select::make('nama_paket')
                    ->label('Nama Paket Wisata')
                    ->options([
                        'One Day Trip' => 'One Day Trip',
                        '2D1N Hanjeli' => '2D1N Hanjeli',
                        '3D2N Living With Hanjeli' => '3D2N Living With Hanjeli',
                    ])
                    ->placeholder('Pilih Paket Wisata')
                    ->native(false)
                    ->live()
                    ->afterStateUpdated(
                        function (?string $state, Set $set) use ($paketWisata): void {
                            $data = $paketWisata[$state ?? ''] ?? null;

                            $set('deskripsi', $data['deskripsi'] ?? null);
                            $set('harga', $data['harga'] ?? null);
                            $set('fasilitas', $data['fasilitas'] ?? null);
                        }
                    )
                    ->required(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi Paket')
                    ->rows(4)
                    ->readOnly()
                    ->columnSpanFull(),

                TextInput::make('harga')
                    ->label('Harga Paket per Orang (Rp)')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->readOnly(),

                Textarea::make('fasilitas')
                    ->label('Fasilitas Paket')
                    ->rows(7)
                    ->readOnly()
                    ->columnSpanFull(),

                // DETAIL PAKET WISATA DINONAKTIFKAN SEMENTARA
                // Menunggu tabel layanan dan detail_paket_wisata
                // dari proses integrasi database kelompok.

            ]);
    }
}
