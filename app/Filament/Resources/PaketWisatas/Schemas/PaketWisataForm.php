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
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class PaketWisataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('nama_paket')
                ->label('Nama Paket Wisata')
                ->placeholder('Masukkan nama paket wisata')
                ->required()
                ->validationMessages([
                    'required' => 'Nama paket wisata wajib diisi.',
                ])
                ->maxLength(255),

            Textarea::make('deskripsi')
                ->label('Deskripsi Paket')
                ->placeholder('Masukkan deskripsi paket wisata')
                ->rows(4)
                ->columnSpanFull(),

            TextInput::make('harga')
                ->label('Harga Paket per Orang (Rp)')
                ->required()
                ->validationMessages([
                    'required' => 'Harga paket wajib diisi.',
                ])
                ->prefix('Rp')
                ->mask(RawJs::make(<<<'JS'
                    $money($input, ',', '.', 0)
                JS))
                ->stripCharacters('.')
                ->numeric()
                ->minValue(0)
                ->helperText('Masukkan harga untuk satu orang wisatawan.'),

            TextInput::make('durasi')
                ->label('Durasi Paket Wisata')
                ->placeholder('Masukkan durasi paket')
                ->numeric()
                ->integer()
                ->required()
                ->validationMessages([
                    'required' => 'Durasi paket wisata wajib diisi.',
                    'integer' => 'Durasi harus berupa bilangan bulat.',
                    'min' => 'Durasi minimal 1 hari.',
                ])
                ->suffix('Hari')
                ->helperText(
                    'Masukkan lama kunjungan paket wisata dalam hari. Contoh: One Day Trip = 1, 2D1N = 2, dan 3D2N = 3 hari.'
                ),

            Textarea::make('fasilitas')
                ->label('Fasilitas Paket')
                ->placeholder("Contoh:\nKonsumsi\nDokumentasi Kegiatan\nHomestay")
                ->rows(7)
                ->columnSpanFull()
                ->helperText(
                    'Masukkan fasilitas yang tersedia dalam paket wisata. Pisahkan setiap fasilitas dengan baris baru.'
                ),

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
                        ->searchPrompt('Ketik untuk mencari kategori layanan...')
                        ->noSearchResultsMessage('Kategori layanan tidak ditemukan.')
                        ->live()
                        ->required()
                        ->validationMessages([
                            'required' => 'Kategori layanan wajib dipilih.',
                        ])
                        ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                    CheckboxList::make('layanan_ids')
                        ->label('Pilih Layanan')
                        ->options(function (Get $get): array {

                            $kategoriId = $get('id_kategori_layanan');

                            if (! $kategoriId) {
                                return [];
                            }

                            return Layanan::query()
                                ->where(
                                    'id_kategori_layanan',
                                    $kategoriId
                                )
                                ->orderBy('nama_layanan')
                                ->pluck(
                                    'nama_layanan',
                                    'id_layanan'
                                )
                                ->all();
                        })
                        ->columns(2)
                        ->searchable()
                        ->searchPrompt('Ketik untuk mencari layanan...')
                        ->noSearchResultsMessage('Layanan tidak ditemukan.')
                        ->bulkToggleable()
                        ->required()
                        ->validationMessages([
                            'required' => 'Minimal satu layanan wajib dipilih.',
                        ])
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
