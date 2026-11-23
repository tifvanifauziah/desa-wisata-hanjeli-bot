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
                    ->label('Harga Layanan')
                    ->money('IDR'),

                TextEntry::make('pihakPenerima.nama_pihak')
                    ->label('Pihak Penerima'),
            ]);
    }
}
