<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Schemas;

use App\Models\IndikatorSdg;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HasilPrediksiSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_indikator')
                    ->label('Indikator SDGs')
                    ->options(
                        fn () => IndikatorSdg::orderBy('nama_indikator')
                            ->pluck('nama_indikator', 'id_indikator'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),
                Select::make('bulan')
                    ->label('Bulan Awal Prediksi')
                    ->options([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',])
                    ->required(),
                TextInput::make('tahun')
                    ->label('Tahun Prediksi')
                    ->numeric()
                    ->default((int) now()->year)
                    ->minValue(2000)
                    ->maxValue(2100)
                    ->required(),
                Select::make('jumlah_periode')
                    ->label('Metode Moving Average')
                    ->options([
                        3 => 'MA 3 (3 Bulan)',
                        4 => 'MA 4 (4 Bulan)',
                        6 => 'MA 6 (6 Bulan)',
                        12 => 'MA 12 (12 Bulan)',])
                    ->default(3)
                    ->required()
                    ->helperText(
                        'Jumlah data sebelumnya yang digunakan untuk menghitung prediksi.'),
                Select::make('jumlah_bulan_prediksi')
                    ->label('Jumlah Bulan yang Diprediksi')
                    ->options([
                        1 => '1 Bulan',
                        3 => '3 Bulan',
                        6 => '6 Bulan',
                        12 => '12 Bulan',])
                    ->default(3)
                    ->required()
                    ->helperText(
                        'Jumlah periode masa depan yang akan dihitung otomatis.'),
                TextInput::make('nilai_prediksi')
                    ->label('Nilai Prediksi')
                    ->readOnly()
                    ->dehydrated(false)
                    ->placeholder('Dihitung otomatis oleh sistem'),
                TextInput::make('tanggal_dibuat')
                    ->label('Tanggal Dibuat')
                    ->default(now()->format('d-m-Y'))
                    ->readOnly()
                    ->dehydrated(false),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->readOnly()
                    ->dehydrated(false)
                    ->placeholder('Dihasilkan otomatis setelah perhitungan')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
