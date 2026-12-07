<?php

namespace App\Filament\Resources\JadwalKunjungans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class JadwalKunjunganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->label('Tanggal Kunjungan')
                    ->required()
                    ->unique(
                        table: 'jadwal_kunjungan',
                        column: 'tanggal',
                        ignoreRecord: true,
                    )
                    ->validationMessages([
                        'unique' => 'Tanggal kunjungan tersebut sudah memiliki jadwal.',
                    ]),

                Select::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Penuh' => 'Penuh',
                    ])
                    ->default('Tersedia')
                    ->required(),
            ]);
    }
}
