<?php
namespace App\Filament\Resources\IndikatorSdgs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class IndikatorSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_indikator')
                ->label('Nama Indikator')
                ->required()
                ->maxLength(255),

            Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(4)
                ->required(),

            TextInput::make('kategori_sdg')
                ->label('Kategori SDG')
                ->required()
                ->maxLength(255),

            TextInput::make('satuan')
                ->label('Satuan')
                ->required()
                ->maxLength(100),
        ]);
    }
}
