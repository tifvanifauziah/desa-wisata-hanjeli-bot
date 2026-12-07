<?php

namespace App\Filament\Resources\PihakPenerimas\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PihakPenerimaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pihak Penerima')
                    ->description('Informasi lengkap pihak penerima Desa Wisata Hanjeli.')
                    ->icon('heroicon-o-user-circle')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('nama_pihak')
                            ->label('Nama Pihak Penerima')
                            ->weight('bold')
                            ->size('lg')
                            ->icon('heroicon-o-user'),

                        TextEntry::make('id_pihak_penerima')
                            ->label('ID Pihak Penerima')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('jenis_pihak')
                            ->label('Jenis Pihak')
                            ->badge()
                            ->color('success')
                            ->formatStateUsing(fn ($state) => ucfirst($state))
                            ->icon('heroicon-o-identification'),
                    ]),
            ]);
    }
}
