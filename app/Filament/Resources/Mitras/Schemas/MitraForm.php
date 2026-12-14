<?php

namespace App\Filament\Resources\Mitras\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mitra')
                    ->description('Masukkan informasi mitra yang bekerja sama.')
                    ->schema([

                        TextInput::make('nama_mitra')
                            ->label('Nama Mitra')
                            ->placeholder('Masukkan nama mitra')
                            ->required()
                            ->maxLength(150),

                        Select::make('id_jenis_mitra')
                            ->label('Jenis Mitra')
                            ->relationship(
                                name: 'jenisMitra',
                                titleAttribute: 'nama_jenis_mitra'
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('nama_jenis_mitra')
                                    ->label('Nama Jenis Mitra')
                                    ->placeholder('Contoh: Pemerintah, UMKM, Komunitas')
                                    ->required()
                                    ->maxLength(100)
                                    ->unique(
                                        table: 'jenis_mitra',
                                        column: 'nama_jenis_mitra'
                                    ),
                            ])
                            ->editOptionForm([
                                TextInput::make('nama_jenis_mitra')
                                    ->label('Nama Jenis Mitra')
                                    ->required()
                                    ->maxLength(100)
                                    ->unique(
                                        table: 'jenis_mitra',
                                        column: 'nama_jenis_mitra',
                                        ignoreRecord: true
                                    ),
                            ]),
                          
                        DatePicker::make('periode_mulai')
                            ->label('Periode Mulai Kerja Sama')
                            ->placeholder('Pilih tanggal mulai')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y'),

                        DatePicker::make('periode_selesai')
                            ->label('Periode Selesai Kerja Sama')
                            ->placeholder('Pilih tanggal selesai')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->afterOrEqual('periode_mulai')
                            ->helperText(
                                'Kosongkan jika kerja sama belum memiliki tanggal selesai.'
                            ),

                        Select::make('status_kerja_sama')
                            ->label('Status Kerja Sama')
                            ->options([
                                'Aktif' => 'Aktif',
                                'Tidak Aktif' => 'Tidak Aktif',
                                'Berakhir' => 'Berakhir',
                            ])
                            ->default('Aktif')
                            ->required()
                            ->native(false),

                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->extraAttributes([
                        'class' => 'mx-auto w-full max-w-3xl',
                    ]),
            ]);
    }
}
