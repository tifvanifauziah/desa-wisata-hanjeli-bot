<?php

namespace App\Filament\Resources\PihakPenerimas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PihakPenerimaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id_pihak_penerima')
                    ->label('ID Pihak Penerima'),

                TextEntry::make('nama_pihak')
                    ->label('Nama Pihak Penerima'),

                TextEntry::make('jenis_pihak')
                    ->label('Jenis Pihak')
                    ->badge(),

                TextEntry::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
