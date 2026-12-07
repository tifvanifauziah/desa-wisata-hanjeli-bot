<?php

namespace App\Filament\Resources\PaketWisatas\Schemas;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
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
                    'Konsumsi',
                    'Dokumentasi Kegiatan',
                ]),
            ],

            '2D1N Hanjeli' => [
                'deskripsi' => 'Paket menginap singkat sarat edukasi.',
                'harga' => 550000,
                'fasilitas' => implode("\n", [
                    'Homestay / Penginapan Warga',
                    'Konsumsi',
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
                    'Tiket Masuk Wisata Geopark Ciletuh-Palabuhanratu',
                    'Konsumsi',
                ]),
            ],
        ];

        return $schema->components([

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

            // LAYANAN DALAM PAKET WISATA

            Repeater::make('layanan_per_kategori')
                ->label('Layanan dalam Paket Wisata')
                ->schema([

                    Select::make('id_kategori_layanan')
                        ->label('Kategori Layanan')
                        ->options(
                            fn () => KategoriLayanan::query()
                                ->orderBy('nama_kategori')
                                ->pluck(
                                    'nama_kategori',
                                    'id_kategori_layanan'
                                )
                                ->all()
                        )
                        ->placeholder('Pilih kategori layanan')
                        ->native(false)
                        ->searchable()
                        ->live()
                        ->required()
                        ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                    CheckboxList::make('layanan_ids')
                        ->label('Pilih Layanan')
                        ->options(function (Get $get): array {
                            $kategoriId = $get('id_kategori_layanan');

                            if (! $kategoriId) {
                                return [];
                            }

                            return Layanan::query()
                                ->where('id_kategori_layanan', $kategoriId)
                                ->orderBy('nama_layanan')
                                ->pluck('nama_layanan', 'id_layanan')
                                ->all();
                        })
                        ->columns(2)
                        ->searchable()
                        ->bulkToggleable()
                        ->required()
                        ->helperText(
                            'Centang layanan yang ingin dimasukkan ke dalam paket wisata.'
                        ),

                ])
                ->defaultItems(1)
                ->addable()
                ->addActionLabel('Tambah Kategori Layanan')
                ->reorderable(false)
                ->collapsible()
                ->columnSpanFull()
                ->helperText(
                    'Tambahkan kategori sesuai aktivitas yang termasuk dalam paket wisata. Kamu dapat memilih beberapa kategori sekaligus.'
                ),

        ]);
    }
}
