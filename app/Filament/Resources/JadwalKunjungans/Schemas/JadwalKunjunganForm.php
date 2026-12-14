<?php

namespace App\Filament\Resources\JadwalKunjungans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JadwalKunjunganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Jadwal Kunjungan')
                ->description('Kelola tanggal kunjungan, kuota maksimal, dan status jadwal wisata.')
                ->schema([

                    DatePicker::make('tanggal')
                        ->label('Tanggal Kunjungan')
                        ->displayFormat('d/m/Y')
                        ->native(false)
                        ->locale('id')
                        ->required()
                        ->unique(
                            table: 'jadwal_kunjungan',
                            column: 'tanggal',
                            ignoreRecord: true,
                        )
                        ->validationMessages([
                            'unique' => 'Tanggal kunjungan tersebut sudah memiliki jadwal.',
                        ]),

                    TextInput::make('kuota')
                        ->label('Kuota Maksimal Pengunjung')
                        ->numeric()
                        ->integer()
                        ->minValue(1)
                        ->required()
                        ->suffix('Orang'),

                    Select::make('status_jadwal')
                        ->label('Status Jadwal')
                        ->options([
                            'Tersedia' => 'Tersedia',
                            'Penuh' => 'Penuh',
                        ])
                        ->default('Tersedia')
                        ->required()
                        ->helperText(
                            'Jadwal yang kuotanya habis akan otomatis ditampilkan sebagai Penuh.'
                        ),

                ])
                ->columns(2)
                ->columnSpanFull(),

        ]);
    }
}
