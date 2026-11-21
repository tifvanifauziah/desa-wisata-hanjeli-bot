<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class HasilPrediksiSdgInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id_prediksi')
                    ->label('ID Prediksi'),

                TextEntry::make('id_indikator')
                    ->label('ID Indikator'),

                TextEntry::make('periode')
                    ->label('Periode Prediksi'),

                TextEntry::make('nilai_prediksi')
                    ->label('Nilai Prediksi')
                    ->numeric(decimalPlaces: 2),

                TextEntry::make('tanggal_dibuat')
                    ->label('Tanggal Dibuat')
                    ->date('d M Y'),

                TextEntry::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('Tidak ada keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
