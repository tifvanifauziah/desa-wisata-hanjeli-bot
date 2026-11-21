<?php

namespace App\Filament\Resources\PihakPenerimas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PihakPenerimaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_pihak')
                    ->label('Nama Pihak Penerima')
                    ->required()
                    ->maxLength(255),

                Select::make('jenis_pihak')
                    ->label('Jenis Pihak')
                    ->options([
                        'wisatawan' => 'Wisatawan',
                        'pengelola' => 'Pengelola',
                        'mitra' => 'Mitra',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required()
                    ->native(false),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
