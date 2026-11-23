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
                    ->required(),

                Select::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'penuh' => 'Penuh',
                        'ditutup' => 'Ditutup',
                    ])
                    ->default('tersedia')
                    ->required(),
            ]);
    }
}
