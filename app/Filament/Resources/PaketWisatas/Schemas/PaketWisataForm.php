<?php

namespace App\Filament\Resources\PaketWisatas\Schemas;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class PaketWisataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Paket Wisata')
                ->schema([

                    TextInput::make('nama_paket')
                        ->label('Nama Paket Wisata')
                        ->required()
                        ->validationMessages([
                            'required' => 'Nama paket wisata wajib diisi.',
                        ])
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('deskripsi')
                        ->label('Deskripsi Paket')
                        ->rows(3)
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
                        ->helperText(
                            'Masukkan harga untuk satu orang wisatawan.'
                        ),

                    TextInput::make('durasi')
                        ->label('Lama Kunjungan')
                        ->numeric()
                        ->integer()
                        ->required()
                        ->validationMessages([
                            'required' => 'Lama Kunjungan paket wisata wajib diisi.',
                            'min' => 'Lama Kunjungan minimal 1 hari.',
                        ])
                        ->suffix('Hari'),

                    Textarea::make('fasilitas')
                        ->label('Fasilitas Paket')
                        ->rows(3)
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Layanan dalam Paket Wisata')
                ->description(
                    'Pilih kategori dan layanan yang termasuk dalam paket wisata.'
                )
                ->schema([

                    Repeater::make('layanan_per_kategori')
                        ->label('Kategori dan Layanan')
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
                                ->native(false)
                                ->searchable()
                                ->searchPrompt(
                                    'Ketik untuk mencari kategori layanan...'
                                )
                                ->noSearchResultsMessage(
                                    'Kategori layanan tidak ditemukan.'
                                )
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
                                ->searchPrompt(
                                    'Ketik untuk mencari layanan...'
                                )
                                ->noSearchResultsMessage(
                                    'Layanan tidak ditemukan.'
                                )
                                ->bulkToggleable()
                                ->required()
                                ->validationMessages([
                                    'required' => 'Minimal satu layanan wajib dipilih.',
                                ])
                                ->helperText(
                                    'Centang layanan yang ingin dimasukkan ke dalam paket wisata.'
                                )
                                ->columnSpanFull(),

                        ])
                        ->columns(1)
                        ->defaultItems(1)
                        ->addable()
                        ->addActionLabel('Tambah Kategori Layanan')
                        ->reorderable(false)
                        ->collapsible()
                        ->columnSpanFull(),

                ])
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

        ]);
    }
}
