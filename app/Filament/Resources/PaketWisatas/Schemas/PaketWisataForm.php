<?php

namespace App\Filament\Resources\PaketWisatas\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaketWisataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ==========================
                // DATA PAKET WISATA
                // ==========================

                TextInput::make('nama_paket')
                    ->label('Nama Paket Wisata')
                    ->required()
                    ->maxLength(255),

                Textarea::make('deskripsi')
                    ->label('Deskripsi Paket')
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('harga')
                    ->label('Harga Paket (Rp)')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('Rp'),

                Textarea::make('fasilitas')
                    ->label('Fasilitas Paket')
                    ->rows(4)
                    ->columnSpanFull(),

                // ==========================
                // DETAIL PAKET WISATA
                // ==========================

                Repeater::make('detailPaketWisata')
                    ->label('Detail Paket Wisata')
                    ->relationship('detailPaketWisata')
                    ->schema([

                        Select::make('id_layanan')
                            ->label('Layanan')
                            ->relationship(
                                'layanan',
                                'nama_layanan'
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('harga')
                            ->label('Harga Layanan (Rp)')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->prefix('Rp'),

                        TextInput::make('subtotal')
                            ->label('Subtotal (Rp)')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->prefix('Rp'),

                    ])
                    ->columns(3)
                    ->defaultItems(0)
                    ->addActionLabel('Tambah Layanan')
                    ->columnSpanFull(),

            ]);
    }
}
