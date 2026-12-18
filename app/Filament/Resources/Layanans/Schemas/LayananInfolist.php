<?php

namespace App\Filament\Resources\Layanans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LayananInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('id_layanan')
                    ->label('ID Layanan'),

                TextEntry::make('nama_layanan')
                    ->label('Nama Layanan'),

                TextEntry::make('harga')
                    ->label('Harga')
                    ->formatStateUsing(fn ($state) => blank($state)
                        ? '-'
                        : 'Rp ' . number_format((float) $state, 0, ',', '.')
                    ),

                TextEntry::make('satuanHarga.nama_satuan')
                    ->label('Satuan Harga')
                    ->placeholder('-'),

                TextEntry::make('kategoriLayanan.nama_kategori')
                    ->label('Kategori Layanan')
                    ->placeholder('-'),

            ]);
    }
}
