<?php

namespace App\Filament\Resources\PengukuranSdgs\Schemas;

use App\Models\IndikatorSdg;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PengukuranSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Pengukuran SDGs')
                ->description('Kelola periode dan hasil pengukuran indikator SDGs.')
                ->schema([

                    // PILIH INDIKATOR SDGs
                    Select::make('id_indikator')
                        ->label('Indikator SDGs')
                        ->options(
                            fn () => IndikatorSdg::orderBy('id_indikator')
                                ->pluck('nama_indikator', 'id_indikator')
                        )
                        ->searchable()
                        ->preload()
                        ->live()
                        ->required()
                        ->afterStateUpdated(function ($state, Set $set) {
                            $set('nilai', null);
                            $set('keterangan', null);
                        })
                        ->columnSpanFull(),

                    // JENIS PERIODE
                    Select::make('jenis_periode')
                        ->label('Jenis Periode')
                        ->options([
                            'bulanan' => 'Bulanan',
                            'tahunan' => 'Tahunan',
                        ])
                        ->live()
                        ->required()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if ($state === 'tahunan') {
                                $set('bulan', null);
                            }

                            $set('nilai', null);
                            $set('keterangan', null);
                        }),

                    // PILIH BULAN
                    Select::make('bulan')
                        ->label('Bulan Pengukuran')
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
                            12 => 'Desember',
                        ])
                        ->visible(fn (Get $get) =>
                            $get('jenis_periode') === 'bulanan'
                        )
                        ->required(fn (Get $get) =>
                            $get('jenis_periode') === 'bulanan'
                        )
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            $set('nilai', null);
                            $set('keterangan', null);
                        }),

                    // TAHUN
                    TextInput::make('tahun')
                        ->label('Tahun')
                        ->numeric()
                        ->default((int) now()->year)
                        ->minValue(2000)
                        ->maxValue(2100)
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            $set('nilai', null);
                            $set('keterangan', null);
                        }),

                    // HASIL PENGUKURAN
                    TextInput::make('nilai')
                        ->label('Hasil Pengukuran')
                        ->formatStateUsing(fn ($state) =>
                            $state !== null
                                ? number_format((float) $state, 0, ',', '.')
                                : null
                        )
                        ->dehydrateStateUsing(fn ($state) =>
                            $state !== null
                                ? str_replace('.', '', (string) $state)
                                : null
                        )
                        ->readOnly()
                        ->dehydrated()
                        ->placeholder('Dihitung otomatis oleh sistem'),

                    // KETERANGAN
                    Textarea::make('keterangan')
                        ->label('Keterangan Hasil')
                        ->rows(2)
                        ->readOnly()
                        ->dehydrated()
                        ->placeholder('Keterangan dihasilkan otomatis oleh sistem')
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

        ]);
    }
}
