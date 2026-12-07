<?php

namespace App\Filament\Resources\Rekenings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class RekeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Rekening & Pembayaran')
                    ->description('Kelola rekening bank dan QRIS untuk pembayaran Desa Wisata Hanjeli.')
                    ->schema([
                        Select::make('nama_bank')
                            ->label('Nama Bank / Pembayaran')
                            ->options([
                                'BNI' => 'BNI',
                                'BCA' => 'BCA',
                                'BRI' => 'BRI',
                                'Mandiri' => 'Bank Mandiri',
                                'BSI' => 'BSI',
                                'BTN' => 'BTN',
                                'QRIS' => 'QRIS',
                            ])
                            ->placeholder('Pilih Bank atau QRIS')
                            ->searchable()
                            ->live()
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('nomor_rekening')
                            ->label('Nomor Rekening')
                            ->placeholder('Masukkan nomor rekening')
                            ->required(fn ($get) => $get('nama_bank') !== 'QRIS')
                            ->visible(fn ($get) => $get('nama_bank') !== 'QRIS')
                            ->maxLength(50),

                        TextInput::make('atas_nama')
                            ->label(fn ($get) => $get('nama_bank') === 'QRIS'
                                ? 'Nama Merchant'
                                : 'Atas Nama')
                            ->placeholder(fn ($get) => $get('nama_bank') === 'QRIS'
                                ? 'Masukkan nama merchant'
                                : 'Masukkan nama pemilik rekening')
                            ->required()
                            ->maxLength(150),

                        FileUpload::make('gambar_qris')
                            ->label('Upload Gambar QRIS')
                            ->image()
                            ->imageEditor()
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('qris')
                            ->visibility('public')
                            ->required(fn ($get) => $get('nama_bank') === 'QRIS')
                            ->visible(fn ($get) => $get('nama_bank') === 'QRIS')
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'Aktif' => 'Aktif',
                                'Tidak Aktif' => 'Tidak Aktif',
                            ])
                            ->default('Aktif')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
